# Hướng dẫn Test Localhost

## 1. Test Build Next.js (Static Export)

```bash
npm run build
```

Sau khi build xong, kiểm tra:
- Thư mục `out/` được tạo
- Các file HTML, CSS, JS có trong `out/`
- File `.htaccess` có trong `out/`
- Các file PHP từ `public/` được copy vào `out/`

## 2. Test Static Files (HTML/CSS/JS)

Sau khi build, có thể test static files bằng cách:

### Option 1: Dùng Python HTTP Server
```bash
cd out
python -m http.server 3000
# Hoặc Python 2
python -m SimpleHTTPServer 3000
```

### Option 2: Dùng Node.js http-server
```bash
npm install -g http-server
cd out
http-server -p 3000
```

Sau đó mở browser: `http://localhost:3000`

**Lưu ý:** Các file PHP sẽ KHÔNG hoạt động với HTTP server này vì cần PHP server.

## 3. Test PHP Files

Để test PHP files, cần PHP server:

### Option 1: PHP Built-in Server
```bash
cd out
php -S localhost:8000
```

Sau đó mở browser: `http://localhost:8000`

### Option 2: XAMPP/WAMP
1. Copy toàn bộ `out/` vào `htdocs/` (XAMPP) hoặc `www/` (WAMP)
2. Mở `http://localhost/out/`

## 4. Test API Endpoints

Sau khi chạy PHP server, test các endpoints:

- `POST http://localhost:8000/send-telegram.php`
- `POST http://localhost:8000/delete-telegram.php`
- `POST http://localhost:8000/edit-telegram.php`
- `POST http://localhost:8000/verify.php`

**Lưu ý:** 
- Cần có file `config.ini` trong cùng thư mục với PHP files
- Cần cấu hình đúng token và chat_id trong `config.ini`

## 5. Kiểm tra Frontend gọi PHP

Mở browser console và kiểm tra:
- Các request đến `/send-telegram.php`, `/delete-telegram.php`, `/verify.php` có được gửi không
- Có lỗi CORS không (nếu có, cần cấu hình PHP để cho phép CORS)

