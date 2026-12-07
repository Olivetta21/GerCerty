<?php
include "../funcs.php";


$credentials = validUserAndGetDB();
$pdo = $credentials['pdo'];

try {
    $p_codi = null;
    $p_nome = null;
    $p_dataini = null;
    $p_datafim = null;

    if (isset($_POST['intervData'])) {
        $arr = json_decode($_POST['intervData'], true);
        $p_dataini = $arr[0];
        $p_datafim = $arr[1];
    } 
    else if (isset($_POST['cert_codis'])) {
        $certCodis = json_decode($_POST['cert_codis'], true);
        if (count($certCodis) > 0) {
            $p_codi = implode(',', $certCodis);
        } else {
            echo correctJson("warn", "nenhum dado retornado");
            exit;
        }
    }
    else if (isset($_POST['nome_cert'])) {
        $p_nome = json_decode($_POST['nome_cert'], true);
    }
    else if (isset($_POST['usando_por']) || isset($_POST['meus_em_uso'])) {
        // Certificados que estao em uso (emusopor) por algum usuario.
        // usando_por: pesquisa pelo nome ou login do usuario (parcial).
        // meus_em_uso: os certificados em uso pelo proprio usuario logado.
        if (isset($_POST['meus_em_uso'])) {
            $p_usuario = $credentials['usuario'];
            auditar($credentials, "Busca de Certificado", "em uso pelo proprio usuario");
            $sql = "SELECT v.* FROM vw_certificado_completo v WHERE v.emusopor = :p_usuario ORDER BY v.venc";
        } else {
            $p_usuario = trim((string) json_decode($_POST['usando_por'], true));
            if ($p_usuario === '') {
                echo correctJson("warn", "informe o nome do usuario");
                exit;
            }
            auditar($credentials, "Busca de Certificado", "usando = " . $p_usuario . ";");
            $p_usuario = '%' . $p_usuario . '%';
            $sql = "SELECT v.* FROM vw_certificado_completo v
                    JOIN usuario u ON u.login = v.emusopor
                    WHERE (u.nome ILIKE :p_usuario_nome OR u.login ILIKE :p_usuario_login)
                    ORDER BY v.venc";
        }

        $stmt = $pdo->prepare($sql);
        if (isset($_POST['meus_em_uso'])) {
            $stmt->bindParam(':p_usuario', $p_usuario, PDO::PARAM_STR);
        } else {
            $stmt->bindParam(':p_usuario_nome', $p_usuario, PDO::PARAM_STR);
            $stmt->bindParam(':p_usuario_login', $p_usuario, PDO::PARAM_STR);
        }
        $stmt->execute();

        $retornar = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($retornar && count($retornar) > 0) {
            echo correctJson2(["certificados" => $retornar]);
            exit;
        } else {
            echo correctJson("warn", "nenhum certificado em uso encontrado");
            exit;
        }
    }
    else {
        echo correctJson("error", "nenhum filtro pro certificado foi fornecido");
        exit;
    }

    $info = "";
    if ($p_codi) $info .= "codi = " . $p_codi . "; ";
    if ($p_nome) $info .= "nome = " . $p_nome . "; ";
    if ($p_dataini) $info .= "dataini = " . $p_dataini . "; ";
    if ($p_datafim) $info .= "datafim = " . $p_datafim . "; ";
    auditar($credentials, "Busca de Certificado", trim($info));

    $sql = "SELECT * FROM fn_get_certificado_filtered(:p_codi, :p_nome, :p_dataini, :p_datafim)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':p_codi', $p_codi, PDO::PARAM_STR);
    $stmt->bindParam(':p_nome', $p_nome, PDO::PARAM_STR);
    $stmt->bindParam(':p_dataini', $p_dataini, PDO::PARAM_STR);
    $stmt->bindParam(':p_datafim', $p_datafim, PDO::PARAM_STR);
    $stmt->execute();
    
    $retornar = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if ($retornar && count($retornar) > 0) {
        echo correctJson2(["certificados" => $retornar]);
        exit;
    } else {
        echo correctJson("warn", "nenhum dado retornado");
        exit;
    }
} catch (PDOException $e) {   
    echo correctJson("error", "erro ao recuperar certificados: " . $e->getMessage());
    exit;
}

echo correctJson("error", "endline");
exit;
?>
