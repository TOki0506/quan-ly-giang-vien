<?php
namespace App\Http\Controllers;

use App\Models\Requests\StoreGiangVienRequest;
use App\Models\BangCap;
use App\Models\DonVi;
use App\Models\GiangVien;
use Illuminate\Http\Request;

class GiangVienConreoller extends Controller
{
     public function index()
     {
        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])->orderBy('ma_gv')->paginate(10);
        return view('giangvien.index', compact('giangViens'));
     } 
    /**
     * hien thi form them moi giang vien
     */
    public function create()
    {
        $khoa = DonVi::with('children')->WhereNull('parent_id')->get();
        $bangCap = BangCap::all();
        return view('giangvien.create', compact('khoa', 'bangCap'));
    }
    /**
     * luu thong tin giang vien moi 
     */
    public function store(StoreGiangVienRequest $request)
    {
        $data = $request->validated();
        $data['ma_gv'] = GiangVien::taoMaMoi(); 
        $giangVien = GiangVien::create($data);
        return redirect()->route('giangvien.index')->with('success', 'Thêm giảng viên thành công.' . $giangVien->ho_ten . '(ma '. $giangVien->ma_gv . ').');
    }
    /**
     * hien thi thong tin chi tiet cua giang vien
     */
    public function show(GiangVien $giangvien)
    {
        $giangvien = $giangvien->load(['donVi.parent', 'bangCap']);
        return view('giangvien.show', compact('giangvien'));
    }

    /**
     * hien thi form chinh sua thong tin giang vien
     */
    public function edit(GiangVien $giangvien)
    {
        //
    }

    /**
     * cap nhat thong tin giang vien
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * xoa thong tin giang vien
     */
    public function destroy(string $id)
    {
        //
    }
}