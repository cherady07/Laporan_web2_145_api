<?php
namespace App\Services;

use App\Models\Item; // Pastikan import model Item
use Illuminate\Support\Facades\Log;

class ItemService {
    // Tambahkan method ini
    public function all() {
        return Item::all();
    }

    public function create(array $data) {
        Log::info('Creating new item: ' . $data['name']);
        return Item::create($data);
    }

    public function update(array $data, $id) {
        Log::info('Updating item ID: ' . $id);
        $item = Item::findOrFail($id);
        $item->update($data);
        return $item;
    }

    public function delete($id) {
        Log::info('Deleting item ID: ' . $id);
        return Item::destroy($id);
    }
}