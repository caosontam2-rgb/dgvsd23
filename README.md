# Hướng dẫn Deploy lên cPanel

## Cách sử dụng GitHub Release

### 1. Tạo Release trên GitHub

```bash
# Commit code
git add .
git commit -m "Update for cPanel"
git push

# Tạo tag và push
git tag v1.0.0
git push origin v1.0.0
```

### 2. GitHub Actions sẽ tự động:
- Build project (tạo thư mục `out/`)
- Copy các file PHP và `.htaccess` vào `out/`
- Tạo file `release.zip`
- Tạo GitHub Release với file zip

### 3. Upload lên cPanel

1. Vào GitHub → Releases → Tải file `release.zip`
2. Upload `release.zip` lên cPanel (thường là `public_html/`)
3. Giải nén file zip → sẽ có thư mục `dist/` với tất cả files
4. Di chuyển tất cả files từ trong `dist/` ra `public_html/` (root của website)
5. Cấu hình `config.ini` với thông tin Telegram của bạn

### Lưu ý:
- File `config.ini` chứa token và chat_id Telegram - nhớ cập nhật trước khi upload
- Đảm bảo các file PHP có quyền thực thi (644 hoặc 755)
- File `.htaccess` phải có trong thư mục root để SPA routing hoạt động

