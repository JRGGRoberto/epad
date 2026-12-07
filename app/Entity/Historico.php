<?php

namespace App\Entity;

use App\Db\Database;

#[\AllowDynamicProperties]
class Historico
{
    public $nome;
    public $campus;
    public $ordem;
    public $usuario;

    /**
     * Método responsável por obter as registros do banco de dados.
     *
     * @param string $where
     * @param string $order
     * @param string $limit
     *
     * @return array
     */
    public static function getRegistros($where = null, $order = null, $limit = null)
    {
        return (new Database('historico'))->select($where, $order, $limit)
                                      ->fetchAll(\PDO::FETCH_CLASS, self::class);
    }
}
