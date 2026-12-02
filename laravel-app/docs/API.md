# Postman Collection và tài liệu route

## Phạm vi hiện tại

Ứng dụng hiện là Laravel MVC render HTML bằng Blade, không phải REST API trả JSON. Chưa có `routes/api.php`; các route được định nghĩa tại `routes/web.php` sử dụng session, CSRF và thường trả HTML hoặc redirect. Vì vậy, Postman Collection này phục vụ kiểm tra route web và gửi thử form, không mô tả một JSON API contract.

Collection: [`postman/K-Tech-Store.postman_collection.json`](./postman/K-Tech-Store.postman_collection.json)

## Import và cấu hình

1. Trong Postman, chọn **Import** và chọn file Collection ở trên.
2. Mở biến của Collection và sửa `baseUrl` thành URL môi trường cần kiểm tra:
   - Local: `http://127.0.0.1:8000`
   - VPS: `https://your-domain.example`
3. Sửa các biến `categorySlug`, `productSlug`, `postSlug`, `productId` và `cartItemId` cho khớp dữ liệu trong database.
4. Để Postman lưu cookie theo domain và tự theo redirect. Gửi một request GET trang web trước các POST để Collection lấy CSRF token từ thẻ `<meta name="csrf-token">` và lưu session cookie.
5. Với **Submit login**, điền `loginEmail` và `loginPassword`. Sau khi đăng nhập, Postman giữ cookie session để dùng các route quản trị.

Collection gửi form dưới dạng `application/x-www-form-urlencoded`, dùng header `X-CSRF-TOKEN` lấy từ trang HTML. Đây là cách thử web form hiện tại; không gửi JSON body và không kỳ vọng response JSON.

## Các request trong Collection

### Đọc, an toàn để chạy lặp lại

| Method | Đường dẫn | Ghi chú |
|---|---|---|
| `GET` | `/` | Trang chủ. |
| `GET` | `/gioi-thieu` | Trang giới thiệu. |
| `GET` | `/danh-muc/{category:slug}` | Có query `q`, `sort`, `page`. |
| `GET` | `/san-pham/{product:slug}` | Chi tiết sản phẩm đang active. |
| `GET` | `/tin-tuc` | Danh sách bài đã xuất bản. |
| `GET` | `/tin-tuc/{post:slug}` | Chi tiết bài đã xuất bản. |
| `GET` | `/lien-he` | Form liên hệ. |
| `GET` | `/dang-nhap`, `/dang-ky` | Form xác thực và nhận CSRF token. |
| `GET` | `/gio-hang` | Giỏ hàng của session hiện tại. |
| `GET` | `/robots.txt`, `/sitemap.xml` | Endpoint SEO. |
| `GET` | `/admin`, `/admin/products`, `/admin/categories`, `/admin/orders`, `/admin/vouchers`, `/admin/reviews` | Chỉ truy cập được khi đã đăng nhập với quyền quản trị. |

### Gửi form hoặc thay đổi dữ liệu

| Method | Đường dẫn | Tác động |
|---|---|---|
| `POST` | `/dang-nhap` | Đăng nhập; cần credentials hợp lệ. |
| `POST` | `/dang-ky` | Tạo tài khoản mới. |
| `POST` | `/dang-xuat` | Hủy session đăng nhập. |
| `POST` | `/lien-he` | Lưu tin nhắn liên hệ vào database. |
| `POST` | `/gio-hang/items` | Thêm sản phẩm vào giỏ session. |
| `PATCH` | `/gio-hang/items/{cartItem}` | Cập nhật số lượng trong giỏ. |
| `DELETE` | `/gio-hang/items/{cartItem}` | Xóa sản phẩm khỏi giỏ. |
| `POST` | `/thanh-toan` | Tạo đơn hàng, cập nhật tồn kho và chuyển giỏ sang trạng thái đã chuyển đổi. |

Các request POST/PATCH/DELETE nằm trong folder **Session web forms (ghi dữ liệu)**. Dùng chúng trên môi trường local hoặc database thử nghiệm; checkout không phải request chỉ đọc. Admin mutation routes được tài liệu hóa ở `README.md` nhưng không được chạy tự động bởi collection nhằm tránh sửa/xóa dữ liệu quản trị ngoài ý muốn.

## Form fields chính và xác thực

- Đăng nhập: `email`, `password`.
- Đăng ký: `name`, `email`, tùy chọn `phone`, `password`, `password_confirmation`, `terms=1`. Mật khẩu tối thiểu 8 ký tự; email phải chưa được dùng.
- Liên hệ: `name`, `email`, `phone`, `message`; tùy chọn `subject`.
- Thêm giỏ hàng: `product_id`, `quantity` từ 1 đến 99; tùy chọn `buy_now=1`.
- Cập nhật giỏ hàng: `quantity` từ 1 đến 99.
- Checkout: `receiver_name`, `receiver_phone`, tùy chọn `receiver_email`, `shipping_address`, `payment_method` (`cod` hoặc `bank_transfer`), tùy chọn `voucher_code`, `note`.

Form lỗi validation sẽ redirect về trang trước đó và lưu lỗi trong session; đó không phải JSON `422`. Route cần quyền nhưng chưa đăng nhập thường redirect sang `/dang-nhap`. Laravel cũng có thể trả `419` nếu CSRF token hoặc session cookie không hợp lệ.

## Kiểm tra route

Trong thư mục `laravel-app`, liệt kê route hiện hành bằng:

```bash
php artisan route:list
```

Để thêm REST API, cần thiết kế và triển khai route/controller JSON cùng contract request/response, authentication/authorization và validation riêng; không nên coi các route Blade hiện tại là API JSON.
