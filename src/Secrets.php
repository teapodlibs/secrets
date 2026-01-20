<?php

namespace Teapodsoft;

use TgVault\Vault;
use TgVault\VaultException;
use TgVault\VaultFactory;

class Secrets
{

    /**
     * @param string $param
     * @param mixed|null $default
     * @param string $path
     * @return mixed
     */
    public static function get(string $param, mixed $default, string $path): mixed
    {
        try {
            static $vault = self::getVault();
            $secret = $vault->getSecret($path);
            $param = $secret->get($param);
            return empty($param) ? $default : $param;
        } catch (\Throwable) {
            return $default;
        }
    }

    /**
     * @return Vault
     * @throws VaultException
     */
    private static function getVault(): Vault
    {
        $secrets = file_get_contents($_SERVER['DOCUMENT_ROOT'] . '/secrets/secrets.json');
        $secrets = json_decode($secrets, true);
        return VaultFactory::create(['type' => 'memory', 'config' => ['secrets' => $secrets]]);
    }

}
