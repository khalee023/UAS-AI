<?php

namespace App\Services;

use App\Models\Rute;
use Illuminate\Support\Facades\Log;

class RouteOptimizationService
{
    private function buildGraph()
    {
        $ruteAktif = Rute::where('status_akses_terbuka', true)->get();
        $graph = [];

        foreach ($ruteAktif as $r) {
            $graph[$r->id_asal][$r->id_tujuan] = (float) $r->waktu_tempuh_jam;
            $graph[$r->id_tujuan][$r->id_asal] = (float) $r->waktu_tempuh_jam;
        }

        return $graph;
    }

    public function findShortestPath($startNode, $endNode)
    {
        $graph = $this->buildGraph();
        
        if (!isset($graph[$startNode]) || !isset($graph[$endNode])) {
            return null;
        }

        $distances = [];
        $previous = [];
        $unvisited = [];

        foreach (array_keys($graph) as $vertex) {
            $distances[$vertex] = INF;
            $previous[$vertex] = null;
            $unvisited[$vertex] = true;
        }
        $distances[$startNode] = 0;

        while (!empty($unvisited)) {
            $minNode = null;
            foreach ($unvisited as $vertex => $val) {
                if ($minNode === null || $distances[$vertex] < $distances[$minNode]) {
                    $minNode = $vertex;
                }
            }

            if ($minNode === $endNode || $distances[$minNode] === INF) {
                break;
            }

            unset($unvisited[$minNode]);

            foreach ($graph[$minNode] as $neighbor => $weight) {
                $alt = $distances[$minNode] + $weight;
                
                if (isset($distances[$neighbor]) && $alt < $distances[$neighbor]) {
                    $distances[$neighbor] = $alt;
                    $previous[$neighbor] = $minNode;
                }
            }
        }

        return $this->reconstructPath($previous, $startNode, $endNode, $distances[$endNode]);
    }

    private function reconstructPath($previous, $startNode, $endNode, $totalDistance)
    {
        $path = [];
        $currentNode = $endNode;

        while ($currentNode !== null) {
            array_unshift($path, $currentNode);
            $currentNode = $previous[$currentNode] ?? null;
        }

        if ($path[0] !== $startNode) {
            return null; 
        }

        return [
            'path' => $path,
            'total_waktu_jam' => $totalDistance
        ];
    }
}