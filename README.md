# Secrets

## Требования 

- PHP 8.4 или выше.

## Установка 

Компонент может быть установлен через [Composer](https://getcomposer.org):

```shell
composer require teapodlibs/secrets
```

# Использование 

```php

// Получить параметр из блока github
$url = \Teapodsoft\Secrets::get('URL', 'localhost', 'github');

// Получить параметр из блока data
$test = \Teapodsoft\Secrets::get('SOME_STRING', 'default string'); 
$newTest = \Teapodsoft\Secrets::get('SOME_STRING')

```

# Документация 

- [Internals](docs/internals.md)

# Лицензия 

Пакет Secrets используется в публичном пространстве и может быть модифицирован или использован в комерческих целях по лицензии от BSD Licence.

Поддерживается командой [TeapodSoft](https://github.com/teapodsoft)
