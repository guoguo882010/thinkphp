<?php
namespace RSHDSDK\ThinkPHP;

class ThinkPHP
{
    /**
     * 从 composer.lock 中读取 topthink/framework 的版本号
     * @return string|null
     */
    public static function getThinkPHPVersion()
    {
        $dir = __DIR__;

        while ($dir !== dirname($dir)) {
            $lockPath = $dir . '/composer.lock';
            if (file_exists($lockPath)) {
                $json = file_get_contents($lockPath);
                $data = json_decode($json, true);
                if (isset($data['packages']) && is_array($data['packages'])) {
                    foreach ($data['packages'] as $package) {
                        if (isset($package['name']) && $package['name'] === 'topthink/framework') {
                            return self::removeV($package['version'] ?? null);
                        }
                    }
                }
                break;
            }
            $dir = dirname($dir); // 向上一级
        }

        return null;
    }

    /**
     * 获取项目根目录
     * 通过查找 composer.lock 确定
     * @return string|null
     */
    public static function getThinkPHPRootPath()
    {
        $dir = __DIR__;

        while ($dir !== dirname($dir)) {
            $lockPath = $dir . '/composer.lock';
            if (file_exists($lockPath)) {
                return $dir;
            }
            $dir = dirname($dir); // 向上一级
        }

        return null;
    }

    /**
     * 查找是否安装 thinkphp
     * @return bool
     */
    public static function isThinkPHPInstalled()
    {
        $version = self::getThinkPHPVersion();

        if (is_string($version)) {
            return true;
        }

        return false;
    }

    /**
     * 移除版本号第一个字符v
     * @param string|null $version
     * @return string|null
     */
    protected static function removeV($version)
    {
        if (empty($version)) {
            return null;
        }

        return  ltrim($version, 'v');
    }
}