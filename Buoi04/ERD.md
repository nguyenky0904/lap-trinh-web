# ERD cá nhân - Quản lý thiết bị

```mermaid
erDiagram
    LOAI_THIET_BI ||--o{ THIET_BI : "phân loại"
    PHONG ||--o{ THIET_BI : "được đặt tại"

    LOAI_THIET_BI {
        INT id PK
        VARCHAR ma_loai UK
        VARCHAR ten_loai UK
    }

    PHONG {
        INT id PK
        VARCHAR ma_phong UK
        VARCHAR ten_phong UK
    }

    THIET_BI {
        INT id PK
        VARCHAR ma_thiet_bi UK
        VARCHAR ten_thiet_bi
        INT loai_id FK
        INT phong_id FK
        INT so_luong
        ENUM tinh_trang
    }
```

Quan hệ:

- Một loại thiết bị có thể có nhiều thiết bị.
- Một phòng có thể chứa nhiều thiết bị.
- Mỗi thiết bị thuộc một loại và được đặt tại một phòng.
- `loai_id` liên kết với `loai_thiet_bi.id`.
- `phong_id` liên kết với `phong.id`.
