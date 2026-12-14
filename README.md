## Creating a command to load dictionary data to redis

    php artisan make:command LoadDictionaryToRedis

    php artisan dictionary:load-redis


## testing total records count

    php artisan tinker --execute="echo Illuminate\Support\Facades\Redis::hlen('dictionary:by_id');"