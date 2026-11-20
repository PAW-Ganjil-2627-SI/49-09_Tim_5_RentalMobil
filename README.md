## Pertama kali setelah clone repo ini

- git checkout -b nama_branch_anda (buat branch dan langsung pindah ke branch yang baru dibuat)
- composer install
- npm install
- copy .env.example dan paste menjadi .env
- php artisan key:generate


## Setelah nya

- php artisan make:model NamaModel -m
- buka file migration dan sesuaikan dengan kebutuhan
- php artisan migrate
- php artisan make:controller NamaController --model=NamaModel --resource
- buka file controller dan sesuaikan dengan kebutuhan
- bikin tampilan blade
- selesai
