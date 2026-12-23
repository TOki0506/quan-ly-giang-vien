<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
 
class StoreGiangVienRequest extends FormRequest
{
    /**
     * cho phep gui yeu cau phan quyen      
     */
    public function authorize(): bool
    {
        return true;
    }
    /**
     * luat kiem tra du lieu
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ho_ten' => 'required|max:100',
            'email' => 'required|email|max:255|unique:giangvien,email',
            // so dien thoai bat dau la so khong 0, co do dai tu 10 ky tu 
            'so_dien_thoai' => ['required', 'regex:/^0[0-9]{9}$/'],
            'donvi_id' => 'required|exists:donvi,id',
            'bangcap_id' => 'nullable|exists:bangcap,id',
        ];
    }

    /**
     * thong bao loi tieng viet
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ho_ten.required' => 'dm nhap ho ten cho bo.',
            'ho_ten.max' => 'dm ho ten khong duoc qua 100 ky tu.',
            'email.required' => 'dm nhap email cho bo.',
            'email.email' => 'dm email khong hop le.',
            'email.unique' => 'dm email da ton tai.',
            'so_dien_thoai.required' => 'dm nhap so dien thoai cho bo.',
            'so_dien_thoai.regex' => 'dm so dien thoai bat dau tu so khong va du 10 s0',
            'donvi_id.required' => 'dm chon don vi cho bo.',
            'donvi_id.exists' => 'dm don vi khong ton tai.',
            'bangcap_id.exists' => 'dm bang cap khong ton tai.',
        ];
    }
}