<?php

namespace App\Entity;

use App\Db\Database;

#[\AllowDynamicProperties]
class PADAtiv3
{
    public $id;
    public $vinculo;
    public $atividade;
    public $nome;
    public $funcao;
    public $orientandos;
    public $ch;
    public $created_at;
    public $updated_at;
    public $user;

    public function add()
    {
        $obDb = new Database('pad3');
        $newId = UuiuD::gera(); // exec('uuidgen -r');
        $obDb->insert([
            'id' => $newId,
            'vinculo' => $this->vinculo,
            'atividade' => $this->atividade,
            'nome' => $this->nome,
            'funcao' => $this->funcao,
            'orientandos' => $this->orientandos,
            'ch' => $this->ch,
            'created_at' => date('Y-m-d H:i:s'),
            // 'updated_at'  => $this->updated_at,
            'user' => $this->user,
        ]);

        return $newId;
    }

    public function atualizar()
    {
        return (new Database('pad3'))->update('id = "'.$this->id.'" ', [
            // 'vinculo'     => $this->vinculo,
            'atividade' => $this->atividade,
            'nome' => $this->nome,
            'funcao' => $this->funcao,
            'orientandos' => $this->orientandos,
            'ch' => $this->ch,
            'updated_at' => date('Y-m-d H:i:s'),
            'user' => $this->user,
        ]);
    }

    public static function get($where = null, $order = null, $limit = null)
    {
        return (new Database('pad3'))->select($where, $order, $limit)
                                      ->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public static function getById($id)
    {
        $where = ' id = "'.$id.'" ';

        return (new Database('pad3'))->select($where)
                                         ->fetchObject(self::class);
    }

    public static function getQntd($where = null)
    {
        return (new Database('pad3'))->select($where, null, null, 'COUNT(*) as qtd')
                                      ->fetchObject()
                                      ->qtd;
    }

    /**
     * Método responsável por excluir a professor do banco.
     *
     * @return bool
     */
    public function excluir()
    {
        return (new Database('pad3'))->delete('id = "'.$this->id.'"');
    }
}
