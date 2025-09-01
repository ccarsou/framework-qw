<?php
class UserModel
{
    private $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function findAll()
    {
        return $this->db->query('SELECT id, nome_completo, email, nivel, ativo, data_cadastro FROM users ORDER BY data_cadastro DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare('SELECT id, nome_completo, email, nivel, ativo FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data)
    {
        $hash = password_hash($data['senha'], PASSWORD_DEFAULT);
        $stmt = $this->db->prepare('INSERT INTO users (nome_completo, email, senha, nivel, ativo) VALUES (?, ?, ?, ?, ?)');
        return $stmt->execute([
            $data['nome_completo'],
            $data['email'],
            $hash,
            $data['nivel'] ?? 'comum',
            $data['ativo'] ?? 1
        ]);
    }

    public function update($id, $data)
    {
        $fields = [];
        $values = [];
        foreach ($data as $k => $v) {
            if ($k !== 'senha' && in_array($k, ['nome_completo', 'email', 'nivel', 'ativo'])) {
                $fields[] = "$k = ?";
                $values[] = $v;
            }
        }
        if (!empty($fields)) {
            $values[] = $id;
            $this->db->prepare("UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?")->execute($values);
        }
        if (!empty($data['senha'])) {
            $hash = password_hash($data['senha'], PASSWORD_DEFAULT);
            $this->db->prepare("UPDATE users SET senha = ? WHERE id = ?")->execute([$hash, $id]);
        }
        return true;
    }

    public function delete($id)
    {
        return $this->db->prepare('DELETE FROM users WHERE id = ?')->execute([$id]);
    }
}
