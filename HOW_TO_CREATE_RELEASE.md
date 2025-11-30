# Cách tạo GitHub Release

## Vấn đề:
Workflow chỉ chạy khi **push tag**, không phải khi push code thường.

## Giải pháp - Tạo Tag:

### Cách 1: Tạo tag từ local (khuyến nghị)

```bash
# Đảm bảo đã commit và push code
git add .
git commit -m "Your commit message"
git push

# Tạo tag
git tag v1.0.0

# Push tag lên GitHub
git push origin v1.0.0
```

### Cách 2: Tạo tag trực tiếp trên GitHub

1. Vào repository trên GitHub
2. Click vào **"Releases"** (bên phải)
3. Click **"Create a new release"**
4. Chọn tag mới: `v1.0.0`
5. Click **"Create release"**

**Lưu ý:** Cách này chỉ tạo release thủ công, không trigger workflow build tự động.

### Cách 3: Tạo tag từ GitHub CLI

```bash
gh release create v1.0.0 --generate-notes
```

## Sau khi push tag:

1. Vào GitHub → **Actions** tab
2. Sẽ thấy workflow **"Build and Release"** đang chạy
3. Đợi workflow hoàn thành (khoảng 2-5 phút)
4. Vào **Releases** tab → sẽ thấy release mới với file `release.zip`

## Kiểm tra workflow có chạy không:

- Vào tab **Actions** trên GitHub
- Nếu thấy workflow đang chạy → OK
- Nếu không thấy gì → chưa push tag hoặc workflow có lỗi

