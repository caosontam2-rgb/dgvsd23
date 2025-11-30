# Danh sách Folder/File nên xóa trước khi push lên GitHub

## ❌ NÊN XÓA (không cần thiết):

### 1. `TEST_LOCAL.md`
- **Lý do**: File hướng dẫn test local, không cần trên GitHub
- **Có thể giữ**: Nếu muốn chia sẻ hướng dẫn với team
- **Kích thước**: ~2 KB

---

## ✅ KHÔNG XÓA (cần cho dev/test localhost):

### 1. `.next/` folder
- **Lý do**: Next.js cache và build files, cần cho `npm run dev` và test local
- **Đã ignore**: Có trong `.gitignore`, không push lên GitHub
- **Kích thước**: Lớn nhưng không push lên GitHub

### 2. `node_modules/` folder  
- **Lý do**: Dependencies, cần cho `npm install`, `npm run dev`, `npm run build`
- **Đã ignore**: Có trong `.gitignore`, không push lên GitHub
- **Kích thước**: Rất lớn nhưng không push lên GitHub

### 3. `out/` folder (nếu có)
- **Lý do**: Build output, có thể cần để test static files
- **Đã ignore**: Có trong `.gitignore`, không push lên GitHub
- **Kích thước**: Lớn nhưng không push lên GitHub

### 4. `dist/` folder (nếu có)
- **Lý do**: Thư mục tạm khi build release
- **Đã ignore**: Có trong `.gitignore`, không push lên GitHub

---

## 📝 ĐÃ XÓA RỒI (không còn trong project):

- ✅ `netlify.toml` - Đã xóa
- ✅ `nginx.conf` - Đã xóa  
- ✅ `pnpm-workspace.yaml` - Đã xóa
- ✅ `src/app/api/` - Đã xóa

---

## 💡 KẾT LUẬN:

**Chỉ cần xóa:**
- `TEST_LOCAL.md` (nếu không muốn giữ trên GitHub)

**Các folder lớn như `.next/`, `node_modules/` đã được ignore trong `.gitignore` nên sẽ KHÔNG push lên GitHub, không cần xóa.**

**Tổng kích thước sẽ push lên GitHub:** Chỉ source code + config files (~ vài MB), không bao gồm `node_modules` và `.next` (có thể hàng trăm MB).

