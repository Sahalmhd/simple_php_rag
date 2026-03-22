<?php

namespace App\Services\RAG;
use App\Services\VectorDB\PineconeService;

class Retriever
{
   public function getContext($query)
{
    $embedder = new Embedder();
    $vector = $embedder->embed($query);

    $pinecone = new PineconeService();
    $results = $pinecone->search($vector);

    $texts = array_map(function ($item) {
        return $item['metadata']['content'] ?? '';
    }, $results);

    return implode("\n", $texts);
}
}