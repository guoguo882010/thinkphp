# 获取当前项目使用的 ThinkPHP 相关信息

可用于所有 ThinkPHP 版本。

## 原理

从根目录中的 composer.lock 确定 thinkphp 相关信息。

## 安装

```php
composer require guoguo882010/thinkphp
```

## 使用

```php

use RSHDSDK\ThinkPHP\ThinkPHP;

//获取 tp 版本号，例：5.1.42
ThinkPHP::getThinkPHPVersion();

//获取 tp 根目录路径，
//linux返回：/www/tp5 （结尾没有/符号）
//windows返回：D:\www\tp5
ThinkPHP::getThinkPHPRootPath();

//tp 是否安装 true 安装 false 没安装
ThinkPHP::isThinkPHPInstalled();

```
