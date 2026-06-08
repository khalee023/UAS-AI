import os
import joblib
import networkx as nx
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel
from typing import List
from ortools.constraint_solver import routing_enums_pb2
from ortools.constraint_solver import pywrapcp

app = FastAPI()

# ==========================================
# 1. ENDPOINT MACHINE LEARNING (URGENSI)
# ==========================================
BASE_DIR = os.path.dirname(os.path.abspath(__file__))
MODEL_PATH = os.path.join(BASE_DIR, 'urgency_model.joblib')

try:
    model = joblib.load(MODEL_PATH)
except Exception as e:
    model = None
    print(f"Peringatan: Model ML gagal dimuat. {e}")

class DemandRequest(BaseModel):
    rasio_korban: float
    skala_permintaan: int
    kategori_encoded: int

@app.post("/predict-urgency")
def predict_urgency(data: DemandRequest):
    if not model:
        raise HTTPException(status_code=500, detail="Model ML tidak aktif.")
    prediksi = model.predict([[data.rasio_korban, data.skala_permintaan, data.kategori_encoded]])[0]
    label = "Rendah" if prediksi == 0 else ("Sedang" if prediksi == 1 else "Tinggi")
    return {"urgensi": label}

# ==========================================
# 2. ENDPOINT SYMBOLIC AI (OR-TOOLS CVRPTW)
# ==========================================
class Edge(BaseModel):
    source: int
    target: int
    weight: float

class Vehicle(BaseModel):
    id: int
    capacity_kg: float

class CVRPTWPayload(BaseModel):
    nodes: List[int]
    edges: List[Edge]
    demands_kg: List[float]
    vehicles: List[Vehicle]

@app.post("/optimize-route")
def optimize_route(data: CVRPTWPayload):
    G = nx.Graph()
    G.add_nodes_from(data.nodes)
    for edge in data.edges:
        G.add_edge(edge.source, edge.target, weight=edge.weight)

    # Pre-processing: Floyd-Warshall untuk Dense Matrix
    try:
        shortest_paths = dict(nx.all_pairs_dijkstra_path_length(G))
    except Exception as e:
        raise HTTPException(status_code=400, detail=f"Kalkulasi graf gagal: {e}")

    distance_matrix = []
    for origin in data.nodes:
        row = []
        for dest in data.nodes:
            # Jika tidak ada rute sama sekali (terisolasi), beri bobot Infinity (999999)
            weight = shortest_paths[origin].get(dest, 999999)
            row.append(int(weight * 100)) 
        distance_matrix.append(row)

    manager = pywrapcp.RoutingIndexManager(len(distance_matrix), len(data.vehicles), 0)
    routing = pywrapcp.RoutingModel(manager)

    def distance_callback(from_index, to_index):
        return distance_matrix[manager.IndexToNode(from_index)][manager.IndexToNode(to_index)]

    transit_callback_index = routing.RegisterTransitCallback(distance_callback)
    routing.SetArcCostEvaluatorOfAllVehicles(transit_callback_index)

    def demand_callback(from_index):
        return int(data.demands_kg[manager.IndexToNode(from_index)])

    demand_callback_index = routing.RegisterUnaryTransitCallback(demand_callback)
    routing.AddDimensionWithVehicleCapacity(
        demand_callback_index, 0, 
        [int(v.capacity_kg) for v in data.vehicles], 
        True, 'Capacity'
    )

    search_parameters = pywrapcp.DefaultRoutingSearchParameters()
    search_parameters.first_solution_strategy = routing_enums_pb2.FirstSolutionStrategy.PATH_CHEAPEST_ARC
    search_parameters.time_limit.FromSeconds(3)

    solution = routing.SolveWithParameters(search_parameters)

    if not solution:
        raise HTTPException(status_code=422, detail="Kapasitas armada tidak mencukupi untuk total demand.")

    routes = []
    for vehicle_id in range(len(data.vehicles)):
        index = routing.Start(vehicle_id)
        route_nodes = []
        while not routing.IsEnd(index):
            node_index = manager.IndexToNode(index)
            route_nodes.append(data.nodes[node_index])
            index = solution.Value(routing.NextVar(index))
        route_nodes.append(data.nodes[manager.IndexToNode(index)])
        
        if len(route_nodes) > 2:
            routes.append({
                "vehicle_db_id": data.vehicles[vehicle_id].id,
                "path": route_nodes
            })

    return {"status": "success", "routes": routes}