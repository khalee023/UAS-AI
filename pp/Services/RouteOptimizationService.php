<?php

namespace App\Services;

use App\Models\Rute;
use Illuminate\Support\Facades\Log;

class RouteOptimizationService
{
    /**
     * Membangun representasi Graf dari tabel Rute
     * Hanya memasukkan rute yang status aksesnya terbuka.
     */
    private function buildGraph()
    {
        $ruteAktif = Rute::where('status_akses_terbuka', true)->get();
        $graph = [];

        foreach ($ruteAktif as $r) {
            // Karena jalan diasumsikan dua arah (undirected graph)
            // Bobot yang digunakan adalah waktu_tempuh_jam
            $graph[$r->id_asal][$r->id_tujuan] = (float) $r->waktu_tempuh_jam;
            $graph[$r->id_tujuan][$r->id_asal] = (float) $r->waktu_tempuh_jam;
        }

        return $graph;
    }

    /**
     * Eksekusi Algoritma Dijkstra
     */
    public function findShortestPath($startNode, $endNode)
    {
        $graph = $this->buildGraph();
        
        if (!isset($graph[$startNode]) || !isset($graph[$endNode])) {
            Log::warning("Node asal atau tujuan tidak ditemukan dalam graf atau terisolasi.");
            return null;
        }

        $distances = [];
        $previous = [];
        $unvisited = [];

        // Inisialisasi
        foreach (array_keys($graph) as $vertex) {
            $distances[$vertex] = INF;
            $previous[$vertex] = null;
            $unvisited[$vertex] = true;
        }
        $distances[$startNode] = 0;

        while (!empty($unvisited)) {
            // Cari node unvisited dengan jarak terkecil
            $minNode = null;
            foreach ($unvisited as $vertex => $val) {
                if ($minNode === null || $distances[$vertex] < $distances[$minNode]) {
                    $minNode = $vertex;
                }
            }

            // Jika node target tercapai atau node tersisa tidak terjangkau (INF)
            if ($minNode === $endNode || $distances[$minNode] === INF) {
                break;
            }

            unset($unvisited[$minNode]);

            // Hitung jarak ke tetangga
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

    /**
     * Rekonstruksi jalur dari titik tujuan mundur ke titik asal
     */
    private function reconstructPath($previous, $startNode, $endNode, $totalDistance)
    {
        $path = [];
        $currentNode = $endNode;

        while ($currentNode !== null) {
            array_unshift($path, $currentNode);
            $currentNode = $previous[$currentNode] ?? null;
        }

        // Validasi apakah jalur benar-benar terbentuk dari awal ke akhir
        if ($path[0] !== $startNode) {
            return null; // Tidak ada rute yang tersedia
        }

        return [
            'path' => $path,
            'total_waktu_jam' => $totalDistance
        ];
    }
}