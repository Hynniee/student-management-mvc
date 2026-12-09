# Student Management MVC

Ứng dụng quản lý sinh viên viết bằng **PHP thuần**, áp dụng mô hình **MVC**, kết nối **MySQL/MariaDB** bằng PDO. Dự án chạy trên XAMPP và phù hợp để tìm hiểu cách request đi qua Router, Controller, Model và View.

## Chức năng

- Đăng nhập và phân quyền `admin` / `user`.
- Xem danh sách, lọc sinh viên theo lớp và xem chi tiết.
- Admin thêm, sửa, xóa sinh viên.
- Quản lý lớp học: xem, thêm, sửa; chỉ hiện nút xóa khi lớp chưa có sinh viên.
- Quản lý chuyên ngành: xem, thêm, sửa; chỉ hiện nút xóa khi chuyên ngành chưa có lớp.
- Menu điều hướng bên trái liên kết đến Sinh viên, Lớp học và Chuyên ngành. Ở mục Sinh viên có dropdown để lọc theo lớp.
- Giao diện danh sách co theo khung; bảng không làm tràn trang theo chiều ngang ở kích thước màn hình thông thường.

## Công nghệ

- PHP 8+
- MySQL hoặc MariaDB
- PDO
- Apache/XAMPP
- Bootstrap 5

## Cài đặt và chạy

1. Clone hoặc chép thư mục dự án vào `xampp/htdocs`.
2. Mở XAMPP Control Panel và khởi động **Apache** cùng **MySQL**.
3. Mở `http://localhost/phpmyadmin/`.
4. Chọn tab **Import** và nạp **một** trong các file SQL dưới đây:

   - `database/database.sql` — tạo schema và dữ liệu khởi tạo mẫu; dùng cho cài mới thông thường.
   - `database/student_db_export.sql` — snapshot đầy đủ được xuất từ CSDL hiện tại của dự án, gồm dữ liệu sinh viên, lớp và chuyên ngành đã bổ sung. File này tạo `student_db` và thay thế các bảng cùng tên; chỉ dùng khi muốn khôi phục snapshot này.

   Không import cả hai file liên tiếp. Snapshot đầy đủ có thể xóa/thay dữ liệu đang có trong các bảng.

5. Kiểm tra cấu hình kết nối trong `config/DataBase.php`. Mặc định: host `localhost`, database `student_db`, user `root`, mật khẩu rỗng.
6. Mở ứng dụng tại `http://localhost/student-management-mvc/public/`.

Nếu thư mục được đặt tên hoặc nằm ở đường dẫn khác trong `htdocs`, thay phần đường dẫn tương ứng trong URL.

## Tài khoản mẫu

| Vai trò | Tên đăng nhập | Mật khẩu |
|---|---|---|
| Quản trị viên | `admin` | `123456` |
| Người dùng | `user1` | `123456` |

Tài khoản và dữ liệu trong database là dữ liệu demo phục vụ học tập.

## Phân quyền

| Chức năng | `admin` | `user` |
|---|---:|---:|
| Xem/lọc danh sách và xem chi tiết sinh viên | Có | Có |
| Thêm, sửa, xóa sinh viên | Có | Không |
| Xem lớp và chuyên ngành | Có | Có |
| Thêm, sửa, xóa lớp và chuyên ngành | Có | Không |

Ứng dụng không cho xóa lớp đang có sinh viên hoặc chuyên ngành đang có lớp trực thuộc để tránh xóa dây chuyền dữ liệu.

## Cấu trúc dự án

```text
student-management-mvc/
├── app/
│   ├── controllers/       # Auth, Student, Class, Major
│   ├── models/            # Truy vấn và thao tác dữ liệu
│   └── views/             # Giao diện theo từng chức năng
├── config/
│   └── DataBase.php       # Kết nối PDO tới MySQL/MariaDB
├── database/
│   ├── database.sql       # Schema và dữ liệu khởi tạo
│   └── student_db_export.sql # Snapshot database hiện tại
├── public/
│   ├── css/               # CSS giao diện
│   └── index.php          # Front Controller
└── routes/
    └── Router.php         # Ánh xạ action tới Controller
```

## Luồng MVC

1. Trình duyệt gửi request tới `public/index.php`.
2. `routes/Router.php` đọc tham số `action` và gọi Controller tương ứng.
3. Controller kiểm tra đăng nhập/quyền, nhận input và điều phối nghiệp vụ.
4. Model truy vấn MySQL bằng PDO và câu lệnh có tham số.
5. View nhận dữ liệu từ Controller và tạo HTML.

Để thêm một chức năng, tạo hoặc cập nhật Model, Controller và View tương ứng, sau đó đăng ký route trong `routes/Router.php`.

## Cơ sở dữ liệu

Database `student_db` gồm các bảng:

- `users`: tài khoản và vai trò.
- `majors`: chuyên ngành.
- `classes`: lớp học, liên kết tới chuyên ngành.
- `students`: sinh viên, liên kết tới lớp.

Các bảng dùng `utf8mb4` để lưu tiếng Việt. Entry point cũng trả response với charset UTF-8.

## Ghi chú

- Đây là ứng dụng demo phục vụ học tập, chưa được thiết kế cho môi trường production.
- Thay tài khoản/mật khẩu MySQL mặc định trong `config/DataBase.php` nếu cấu hình XAMPP của bạn khác.
- `create-structure.ps1` chỉ dùng để tạo bộ khung thư mục cho dự án mới; không cần chạy với source code đã hoàn chỉnh này.
- Mã nguồn gốc thuộc tác giả/nhóm tác giả của giáo trình Phát triển ứng dụng web mã nguồn mở. Sinh viên được phép fork và chỉnh sửa theo thông báo trong repository gốc.
