# Commands

```shell 
docker compose run --rm php ...
docker compose run --rm php php bin/console ...
```

## Architecture
Discount "module" is relied on Product "module" and Product has no dependency on Discount.
To calculate discount - a Strategy pattern mixed with a Template Method pattern is used.

For proper usage Discount Repository should be introduced as source of available discounts. 
There were shortcuts / oversimplified implementation for demo purposes and lack of my free time. 