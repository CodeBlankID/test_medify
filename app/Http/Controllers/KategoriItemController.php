<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use Illuminate\Http\Request;

class KategoriItemController extends Controller
{
    function index() {
        return view('kategori_items.index.index');
    }
      function search(Request $request) {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = KategoriItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode_kategori_item', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama_kategori_item', 'LIKE', '%' . $nama . '%');

        $data_search = $data_search->select('kode_kategori_item', 'nama_kategori_item')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }
      function formView($method, $id = 0) {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = KategoriItem::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }
      function formSubmit(Request $request, $method, $id = 0) {
         if ($method == 'new') {
            $data_item = new KategoriItem;
            $kode = KategoriItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $data_item = KategoriItem::find($id);
            $kode = $data_item->kode_kategori_item;
        }

        $data_item->nama_kategori_item = $request->nama;
        $data_item->kode_kategori_item = $kode;
        $data_item->save();

        return redirect('kategori-items');
    }
      function singleView($kode) {
         $data['data'] = KategoriItem::where('kode_kategori_item', $kode)->first();
        return view('kategori_items.single.index', $data);
    }
     function delete($id) {

        KategoriItem::find($id)->delete();
        return redirect('kategori-items');
    }

}
