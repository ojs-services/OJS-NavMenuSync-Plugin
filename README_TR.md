# OJS 3.3 Gezinti Menüsü Senkronizasyonu Eklentisi

Çok dergili Open Journal Systems (OJS) kurulumları için bir yardımcı eklenti. Yeni dergilerin ilk kurulumunu hızlandırmak amacıyla, yapılandırılmış bir derginin gezinti menü yapısını diğer dergilere kopyalar — öğeler, hiyerarşi, atamalar ve tüm dil ayarları tek işlemde aktarılır.

Birden fazla dergi kurulurken özellikle kullanışlıdır: ilk derginin menüleri tam yapılandırıldıktan sonra aynı yapıyı diğer tüm dergilere elle oluşturmadan hızlıca yayabilirsiniz.

## Özellikler

- **Tam Menü Çoğaltma** — Menüleri, menü öğelerini, üst-alt hiyerarşisini, sıralama düzenini ve tüm dile özgü ayarları (başlık, içerik, uzak URL) dergiler arasında kopyalar.
- **Yerleşik Tür Desteği** — OJS'nin tüm yerleşik menü öğesi türlerini (Hakkında, İletişim, Yayın Kurulu, Gönderi, Arşiv, Gizlilik vb.) ve özel öğeleri destekler.
- **Çok Dilli Farkındalık** — Senkronizasyon sırasında tüm yapılandırılmış dillerdeki (ör. Türkçe, İngilizce, Fransızca) çevirileri korur.
- **Zorunlu Önizleme** — Herhangi bir değişiklik yapılmadan önce kaynak derginin menü yapısını ve hedef derginin durumunu (menü/öğe sayıları, etkilenen alanlar) görüntüleyin.
- **İçerik Kapsamı** — Tam menü yapısını içerikle birlikte (varsayılan) veya yalnız yapıyı (özel sayfa içerikleri ve uzak URL'ler olmadan) kopyalayın.
- **Kopyalama Modu** — Yalnız etkin (atanmış) menü öğelerini veya atanmamışlar dahil tüm öğeleri kopyalamayı seçin.
- **Temizle ve Değiştir** — Senkronizasyondan önce hedef dergideki tüm mevcut menüleri silme veya alana göre seçmeli değiştirme seçeneği.
- **Otomatik Yedek** — Her senkronizasyondan önce hedef derginin menülerinin tam yedeği oluşturulur. Gerektiğinde tek tıkla geri yükleyin.
- **İşlem Kaydı** — Her senkronizasyon zaman damgası, operatör, kaynak/hedef ve sonuç sayılarıyla kaydedilir.
- **CSRF Koruması** — Tüm durum değiştiren işlemler CSRF belirteci doğrulamasıyla korunur.
- **Site Yöneticisi Kısıtlaması** — Yalnız site yöneticileri senkronizasyon özelliklerine erişebilir; yetkisiz dergiler arası veri erişimi engellenir.
- **Dil Yedeği** — Eksik çeviriler için İngilizce metinler otomatik olarak yedek dil olarak kullanılır.

## Gereksinimler

- OJS 3.3.0.0 – 3.3.0.21
- PHP 7.3 veya üzeri
- Site yöneticisi erişimi

## Kurulum

1. Son sürümü [Releases](https://github.com/ojs-services/OJS-NavMenuSync-Plugin/releases) sayfasından indirin.

2. OJS eklenti dizininize çıkarın:

   ```
   plugins/generic/navMenuSync/
   ```

3. Herhangi bir dergide **Ayarlar > Web Sitesi > Eklentiler > Genel Eklentiler** bölümüne gidin.

4. **Gezinti Menüsü Senkronizasyonu** eklentisini etkinleştirin.

## Kullanım

1. Hedef dergiye gidin (menüleri **kopyalamak istediğiniz** dergi).
2. **Ayarlar > Web Sitesi > Eklentiler > Genel Eklentiler** bölümüne gidin.
3. **Gezinti Menüsü Senkronizasyonu** eklentisini bulun ve **Menüleri Senkronize Et**'e tıklayın.
4. Açılır listeden kaynak dergiyi seçin.
5. Seçeneklerinizi belirleyin:
   - **İçerik kapsamı** — tam (menüler + içerik) veya yalnız yapı (tür ve başlıklar).
   - Ek ayarlar için **Gelişmiş Seçenekler**'i genişletin:
     - **Mevcut menüleri temizle** — kopyalamadan önce hedef dergideki tüm menüleri siler.
     - **Kopyalama modu** — yalnız etkin öğeleri veya atanmamışlar dahil tüm öğeleri kopyalayın.
     - **Geri Yükle** — son yedeği geri yükleyin (varsa).
6. Menü yapısını incelemek ve hedef dergi üzerindeki etkisini görmek için **Kaynak Menüleri Önizle**'ye tıklayın.
7. Önizlemeyi inceleyin, onay kutusunu işaretleyin ve **Kopyala ve Değiştir**'e tıklayın.
8. Sayfayı yenileyin veya doğrulamak için **Ayarlar > Web Sitesi > Gezinti** bölümüne gidin.

## Yedek ve Geri Yükleme

Her senkronizasyondan önce hedef derginin gezinti menülerinin yedeği otomatik olarak oluşturulur. Yedek tüm menüleri, öğeleri ve atamaları içerir.

Geri yüklemek için:
1. Eklenti ayarlarını açın (Menüleri Senkronize Et).
2. **Gelişmiş Seçenekler**'i genişletin.
3. **Son Yedeği Geri Yükle**'ye tıklayın.

Yedekler dergi bazında saklanır. Yalnız en son yedek tutulur.

## Yerelleştirme

Eklenti şu dillerde çeviri içerir:

- İngilizce (`en_US`)
- Türkçe (`tr_TR`)

Eksik çeviriler otomatik olarak İngilizce'ye döner. `locale/` altında yeni bir dil dizini oluşturarak ek çeviriler eklenebilir.

## Uyumluluk

| OJS Sürümü | Eklenti Sürümü |
|---|---|
| 3.3.0.0 – 3.3.0.21 | 1.1.0.0 |
| 3.3.x | 1.0.0.0 |

## Lisans

Bu eklenti GNU Genel Kamu Lisansı v3.0 kapsamında lisanslanmıştır. Ayrıntılar için [LICENSE](LICENSE) dosyasına bakın.

## Katkıda Bulunanlar

[OJS Services](https://github.com/ojs-services) tarafından geliştirilmiştir.
