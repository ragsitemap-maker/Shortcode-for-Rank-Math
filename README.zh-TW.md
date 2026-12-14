# Shortcode for Rank Math

[English](README.md) | **繁體中文**

**[下載 WordPress 安裝包 · 1.1.5 ZIP](https://github.com/ragsitemap-maker/Shortcode-for-Rank-Math/releases/download/v1.1.5/shortcode-for-rank-math-1.1.5.zip)**  ·  [版本說明](https://github.com/ragsitemap-maker/Shortcode-for-Rank-Math/releases/tag/v1.1.5)

WordPress 6.7+  ·  PHP 7.4+

在 WordPress 頁面或以文章為來源的 Elementor Loop Item 顯示 Rank Math SEO 資料。可到「工具 → Shortcode Rank Math」複製短代碼。

## 安裝與更新

1. 更新前請備份網站檔案與資料庫。下載上方的 `shortcode-for-rank-math-1.1.5.zip`。
2. 在 WordPress 後台開啟「外掛 → 安裝外掛 → 上傳外掛」，上傳原始 ZIP 並啟用。
3. 更新時請保留 `shortcode-for-rank-math/` 目錄名稱。GitHub 自動產生的 Source code 壓縮檔僅供查看原始碼。

## 開始使用

先停用註冊同名短代碼的舊程式片段，再將短代碼貼到頁面或 Loop Item。

| 短代碼 | 輸出 |
| --- | --- |
| `[rm_seo_title]` | 解析變數後的 SEO 標題 |
| `[rm_focus_keyword]` | 所有焦點關鍵字 |
| `[rm_focus_keyword_primary]` | 第一個焦點關鍵字 |
| `[rm_primary_category]` | 主要分類名稱 |

需要分類連結時使用 `[rm_primary_category output="link"]`。更新後請清除一次 Elementor 與頁面快取。



授權方式 · [GPL-2.0-or-later](https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
