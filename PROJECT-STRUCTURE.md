# Cấu trúc dự án K-Tech Store

Tài liệu này mô tả cấu trúc hiện tại của repository và vị trí nên đặt mã nguồn mới. Ứng dụng Laravel đang được phát triển nằm trong `laravel-app/`; các thư mục PHP và tài nguyên ở cấp repository là phần cũ, không phải cấu trúc Laravel chính.

## Cây thư mục

```text
Mobile Phone shop/
├── README.md
├── PROJECT-STRUCTURE.md
├── css/                         # CSS giao diện cũ ở cấp repository
├── database/                    # Thư mục cũ ở cấp repository
├── img/                         # Ảnh cũ/ảnh dùng lại; bản Laravel nằm trong public/img
├── js/                          # JavaScript giao diện cũ ở cấp repository
├── public/                      # Thư mục cũ ở cấp repository
├── index.php                    # Dispatcher PHP cũ, không phải entry point Laravel
└── laravel-app/                 # Ứng dụng Laravel chính
    ├── app/
    │   ├── Http/Controllers/
    │   │   └── Admin/           # Controller cho trang quản trị
    │   ├── Models/              # Eloquent models
    │   ├── Providers/            # Service providers
    │   └── Services/             # Logic nghiệp vụ dùng chung
    ├── bootstrap/                # Khởi tạo ứng dụng và middleware
    ├── config/                   # Cấu hình Laravel
    ├── database/
    │   ├── factories/
    │   ├── migrations/
    │   ├── seeders/
    │   ├── database.sqlite       # Database SQLite cục bộ
    │   └── etech_store.sql       # Schema và dữ liệu mẫu MySQL
    ├── docs/                     # Tài liệu API và collection Postman
    ├── public/                   # Document root và tài nguyên công khai
    │   ├── build/                # Tài nguyên được biên dịch bởi Vite
    │   ├── css/
    │   ├── img/
    │   ├── js/
    │   └── index.php             # Entry point HTTP của Laravel
    ├── resources/
    │   ├── css/                  # CSS nguồn được xử lý bởi Vite
    │   ├── js/                   # JavaScript nguồn
    │   └── views/                # Blade templates: store, auth, admin, layouts
    ├── routes/
    │   ├── web.php               # Route giao diện cửa hàng và quản trị
    │   └── console.php           # Console routes
    ├── storage/                  # Log, cache, session và file runtime
    ├── tests/
    │   ├── Feature/
    │   └── Unit/
    ├── .env.example
    ├── artisan
    ├── composer.json
    ├── package.json
    └── vite.config.js
```

`vendor/`, `node_modules/`, `.env` và các file build/cache là thư mục hoặc dữ liệu sinh ra theo môi trường; chúng không phải nơi đặt mã nguồn ứng dụng.

## Luồng tổ chức mã nguồn

- **HTTP và nghiệp vụ:** route khai báo trong `laravel-app/routes/web.php`; controller trong `laravel-app/app/Http/Controllers/` nhận request và điều phối nghiệp vụ. Các controller quản trị nằm trong thư mục `Admin/`.
- **Dữ liệu:** model nằm trong `laravel-app/app/Models/`. Logic có thể tái sử dụng giữa các controller nên đặt trong `laravel-app/app/Services/` (hiện có `CartService`).
- **Giao diện:** Blade templates nằm trong `laravel-app/resources/views/`; CSS/JavaScript nguồn nằm trong `laravel-app/resources/css/` và `laravel-app/resources/js/`. Vite biên dịch đầu ra vào `laravel-app/public/build/`.
- **Tài nguyên tĩnh:** ảnh và các file được phục vụ trực tiếp đặt trong `laravel-app/public/`, chẳng hạn `public/img/`.
- **Dữ liệu và kiểm thử:** schema SQL, migrations, factories và seeders thuộc `laravel-app/database/`; kiểm thử thuộc `laravel-app/tests/`.
- **Tài liệu tích hợp:** hướng dẫn API và collection Postman nằm trong `laravel-app/docs/`.

## Quy tắc thêm mã mới

1. Chạy lệnh Composer, Artisan, npm và Vite từ `laravel-app/`.
2. Thêm trang mới bằng route trong `routes/web.php`, controller trong `app/Http/Controllers/` và view trong `resources/views/`.
3. Đặt CSS/JavaScript mới trong `resources/`; không chỉnh trực tiếp file sinh ra trong `public/build/`.
4. Đặt ảnh/tài nguyên cần truy cập bằng URL trong `public/`.
5. Không thêm chức năng mới vào `index.php`, `css/`, `js/` hoặc `public/` ở cấp repository; các vị trí này thuộc cấu trúc cũ. Entry point Laravel là `laravel-app/public/index.php`.
