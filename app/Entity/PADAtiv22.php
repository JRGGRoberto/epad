<?php

namespace App\Entity;

use App\Db\Database;

#[\AllowDynamicProperties]
class PADAtiv22
{
    public $id;
    public $vinculo;
    public $id_co;
    public $atividade;
    public $estudante;
    public $curso;
    public $serie;
    public $ch;
    public $created_at;
    public $updated_at;
    public $user;

    public function add()
    {
        $obDb = new Database('pad22');
        $newId = UuiuD::gera(); // exec('uuidgen -r');
        $obDb->insert([
            'id' => $newId,
            'vinculo' => $this->vinculo,
            'id_co' => $this->id_co,
            'atividade' => $this->atividade,
            'estudante' => $this->estudante,
            'curso' => $this->curso,
            'serie' => $this->serie,
            'ch' => $this->ch,
            'created_at' => date('Y-m-d H:i:s'),
            // 'updated_at' => $this->updated_at,
            'user' => $this->user,
        ]);

        return $newId;
    }

    public function atualizar()
    {
        return (new Database('pad22'))->update('id = "'.$this->id.'" ', [
            // 'vinculo'     => $this->vinculo,
            'atividade' => $this->atividade,
            'estudante' => $this->estudante,
            'curso' => $this->curso,
            'serie' => $this->serie,
            'ch' => $this->ch,
            'updated_at' => date('Y-m-d H:i:s'),
            'user' => $this->user,
        ]);
    }

    public static function get($where = null, $order = null, $limit = null)
    {
        return (new Database('pad22v'))->select($where, $order, $limit)
                                      ->fetchAll(\PDO::FETCH_CLASS, self::class);
    }

    public static function getById($id)
    {
        $where = ' id = "'.$id.'" ';

        return (new Database('pad22v'))->select($where)
                                         ->fetchObject(self::class);
    }

    public static function getQntd($where = null)
    {
        return (new Database('pad22'))->select($where, null, null, 'COUNT(*) as qtd')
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
        return (new Database('pad22'))->delete('id = "'.$this->id.'"');
    }
}
