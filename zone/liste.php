<?php
require_once("../header.php");
?>
    <div class="container">
        <div class="row mb-3">
            <div class="col">
                <h1>Liste des zones</h1>
            </div>
        </div>
        <div class="row mb-3">
             <div class="col">
                 <a href="<?=SITE_URL?>/zone/create-update.php" class="btn btn-sm btn-primary">
                     <i class="fa-solid fa-circle-plus"></i> Ajouter une zone
                 </a>
             </div>
        </div>
        <div class="row">
            <div class="col">
                <div class="card">
                    <div class="card-body">
                        <table class="table table-hover">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Code zone</th>
                                <th>Libelle zone</th>
                                <th>Employe zone</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php
                            $stmt = $db->query("SELECT * FROM zone");
//                            $sql .= "INNER JOIN nom_emp,prenom_emp ON zone.id_employe = employe.id_employe ";
                            $stmt = $db->query($sql);
                            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach($rows as $zone) :
                            ?>
                                <tr>
                                    <td><?= $zone['id_zone'];?></td>
                                    <td><?= $zone['code_zone'];?></td>
                                    <td><?= $zone['libelle_zone'];?></td>
                                    <td><?= $zone['id_employe'];?></td>
                                    <td> <form action="<?= SITE_URL; ?>/zone/create-update.php" method="POST" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $zone['id_zone']; ?>">
                                            <button type="submit" class="btn btn-primary btn-sm me-1">
                                                <i class="fa fa-solid fa-pencil"></i>
                                            </button>
                                        </form>

                                        <form action="<?= SITE_URL; ?>/zone/result.php" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette zone')">
                                            <input type="hidden" name="id" value="<?= $zone['id_zone']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm me-1" name="action" value="delete">
                                                <i class="fa fa-solid fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php
                            endforeach;
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    require_once("../footer.php");
