# Student Manager Plugin

## 1. Giới thiệu

**Student Manager** là một plugin WordPress giúp quản lý thông tin sinh viên thông qua Custom Post Type, Meta Box và Shortcode.

Plugin cho phép:

* Thêm/sửa/xóa sinh viên trong trang quản trị
* Lưu trữ thông tin bổ sung (MSSV, Lớp, Ngày sinh)
* Hiển thị danh sách sinh viên ra ngoài frontend bằng shortcode

---

## 2. Chức năng chính

### A. Backend (Quản trị)

* Tạo Custom Post Type: **Sinh viên**
* Hỗ trợ:

  * Title: Họ tên sinh viên
  * Editor: Ghi chú / Tiểu sử
* Meta Box gồm:

  * MSSV (text)
  * Lớp (dropdown: CNTT, Kinh tế, Marketing)
  * Ngày sinh (date)
* Bảo mật:

  * Sử dụng **Nonce**
  * Sanitize dữ liệu trước khi lưu

---

### B. Frontend (Hiển thị)

* Sử dụng shortcode:

```
[danh_sach_sinh_vien]
```

* Hiển thị danh sách sinh viên dưới dạng bảng:

| STT | MSSV | Họ tên | Lớp | Ngày sinh |

---

## 3. Cài đặt

### Cách 1: Upload plugin

1. Nén thư mục `student-manager` thành file `.zip`
2. Vào WordPress Admin
3. Chọn:

   * Plugins → Add New → Upload Plugin
4. Upload file `.zip`
5. Nhấn **Activate**

---

## 4. Cách sử dụng

### Bước 1: Thêm sinh viên

* Vào menu **Sinh viên**
* Chọn **Add New**
* Nhập:

  * Họ tên
  * MSSV
  * Lớp
  * Ngày sinh
* Nhấn **Publish**

---

### Bước 2: Hiển thị danh sách

* Tạo một Page mới
* Thêm shortcode:

```
[danh_sach_sinh_vien]
```

* Nhấn **Publish**

---

## 5. Cấu trúc thư mục

```
student-manager/
│
├── student-manager.php
├── includes/
│   ├── cpt.php
│   ├── metabox.php
│   └── shortcode.php
└── assets/
    └── style.css
```

---

## 6. Screenshot


![Kết quả](ketqua.png)
---

