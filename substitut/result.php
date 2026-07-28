<?php require_once("../header.php"); ?>
    <div class="container">
        <div class="row">
            <div class="col">
                <?php
                $sql = "";
                $params = [];
                $phrase_reussite = "Le substitut à bien été ";
                if (!empty($_POST['action'])) :
                    switch ($_POST['action']) :
                        case 'create' :
                            $sql="INSERT INTO substituer(id_aliment_base, id_aliment_substitue) VALUES(:id_aliment_base, :id_aliment_substitue)";
                            $params = [
                                    ':id_aliment_base' => $_POST['id_aliment_base'],
                                    ':id_aliment_substitue' => $_POST['id_substitut']
                            ];
                            $phrase_reussite .= "ajoutée.";
                            break;
                        case 'delete' :
                            $sql="DELETE FROM substituer WHERE id_aliment_base = :id_aliment_base AND id_aliment_substitue = :id_aliment_substitue";
                            $params = [
                                    ':id_aliment_base' => $_POST['id_aliment_base'],
                                    ':id_aliment_substitue' => $_POST['id_substitut']
                            ];
                            $phrase_reussite .= "supprimée.";
                            break;
                        default :
                            echo "action inconnue";
                            break;
                    endswitch;
                endif;
                if(!empty($sql)) :
                    try{
                        $stmt = $db->prepare($sql);
                        $stmt->execute($params);
                        echo "<div class='alert alert-success'>$phrase_reussite</div>";
                    } catch(PDOException $e){
                        echo "<div class='alert alert-danger'>" . $e->getMessage() ."</div>";
                    }
                endif;
                ?>
            </div>
        </div>
    </div>
<?php require_once("../footer.php"); ?>