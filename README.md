Lisans Sales Api
Bu projede, dijital yazılım lisanslarının satışını ve yönetimini sağlayan bir API geliştirilmiştir. API, ürünlerin listelenmesi, lisansların oluşturulması ve kullanıcıların lisanslarını görüntülemesi gibi temel işlevleri içermektedir.
Projede, Laravel framework'ü kullanılarak RESTful API standartlarına uygun bir şekilde geliştirilmiştir. Veritabanı olarak MySQL tercih edilmiştir ve Eloquent ORM kullanılarak veri işlemleri gerçekleştirilmiştir.
API, ürünlerin ve lisansların yönetimi için gerekli olan CRUD (Create, Read, Update, Delete) işlemlerini desteklemektedir. Ayrıca, kullanıcıların lisanslarını görüntüleyebilmeleri için özel bir endpoint de bulunmaktadır.

Kullanılan technolojiler:
- Laravel Framework
- MySQL
- Eloquent ORM
- RESTful API
- PHP 8.x
- Composer
- Postman (API testleri için)
- Queue & Jobs


Kurulum:
1. Projeyi klonlayın:
```bashgit clone    
2. Proje dizinine gidin:
```bashcd lisans-sales-api
3. Bağımlılıkları yükleyin:
```bashcomposer install
4. .env dosyasını oluşturun ve veritabanı bilgilerinizi ekleyin:
```bashcp .env.example .env
5. Veritabanını oluşturun ve migrasyonları çalıştırın:
```bashphp artisan migrate
6. İsterseniz, örnek verileri eklemek için seeder'ları çalıştırabilirsiniz:
```bashphp artisan db:seed
7. Geliştirme sunucusunu başlatın:
```bashphp artisan serve
Queue worker'ı başlatmak için ayrı bir terminalde aşağıdaki komutu çalıştırın:
```bashphp artisan queue:work
API artık http://localhost:8000 adresinde çalışıyor olacaktır.