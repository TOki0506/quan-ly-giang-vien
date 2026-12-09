<?php 

  

namespace App\Http\Controllers; 

  

class PageController extends Controller 

{ 

    // Hiển thị trang giới thiệu: truyền dữ liệu bằng mảng 

    public function about() 

    { 

        return view('about', [ 

            'monHoc' => 'MH31 - Xây dựng website bằng phần mềm mã nguồn mở', 

            'donVi' => 'Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội', 

            'congNghe' => ['PHP 8.2', 'Laravel 12', 'MySQL', 'Bootstrap 5', 'Git/GitHub'], 

        ]); 

    } 

  

    // Hiển thị danh sách giảng viên từ mảng dữ liệu mẫu 

    public function danhSachGiangVien() 

    { 

        $giangViens = [ 

            [ 

                'ma_gv' => 'GV001', 

                'ho_ten' => 'Đỗ Văn Uy', 

                'email' => 'Uydv@hactech.edu.vn', 

                'so_dien_thoai' => '0912345601', 

                'don_vi' => 'Khoa Công nghệ thông tin', 

                'bang_cap' => 'Trưởng Khoa', 

            ], 

            [ 

                'ma_gv' => 'GV002', 

                'ho_ten' => 'Lê Thị Hòa', 

                'email' => 'Hoalt@hactech.edu.vn', 

                'so_dien_thoai' => '0912345602', 

                'don_vi' => 'Khoa Công nghệ thông tin', 

                'bang_cap' => 'Thạc sĩ', 

            ], 

            [ 

                'ma_gv' => 'GV003', 

                'ho_ten' => 'Nguyễn Thị Ngọc Bích', 

                'email' => 'Bichnt@hactech.edu.vn', 

                'so_dien_thoai' => '0912345603', 

                'don_vi' => 'Khoa Công nghệ thông tin', 

                'bang_cap' => 'Tiến sĩ', 

            ], 

            [ 

                'ma_gv' => 'GV004', 

                'ho_ten' => 'Mai Tiến Đạt', 

                'email' => 'Datmt@hactech.edu.vn', 

                'so_dien_thoai' => '0912345604', 

                'don_vi' => 'Khoa Công nghệ thông tin', 

                'bang_cap' => 'Tiến sĩ', 

            ], 

            [ 

                'ma_gv' => 'GV005', 

                'ho_ten' => 'Nguyễn Thị Hải Yến', 

                'email' => 'Yenn@hactech.edu.vn', 

                'so_dien_thoai' => '0912345605', 

                'don_vi' => 'Khoa Công nghệ thông tin', 

                'bang_cap' => 'Thạc sĩ', 

            ], 
                        [ 

                'ma_gv' => 'SV001', 

                'ho_ten' => 'Phạm Trung Đức', 

                'email' => 'ducpt@hactech.edu.vn', 

                'so_dien_thoai' => '09362746326', 

                'don_vi' => 'Đệ Tử chân chuyền của trưởng khoa', 

                'bang_cap' => 'Cao Đẳng', 

            ],

        ]; 

  

        return view('pages.giang-vien', compact('giangViens')); 

    } 

} 