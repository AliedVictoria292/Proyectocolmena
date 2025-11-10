<h1>Listado de Monitoreos</h1>
<a href="index.php?controlador=monitoreo&accion=crear">Nuevo Monitoreo</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Fecha</th>
        <th>Temperatura</th>
        <th>Humedad</th>
        <th>Colmena</th>
        <th>Acciones</th>
    </tr>
    <?php while ($fila = $monitoreos->fetch_assoc()) { ?>
    <tr>
        <td><?= $fila['id'] ?></td>
        <td><?= $fila['fecha'] ?></td>
        <td><?= $fila['temperatura'] ?></td>
        <td><?= $fila['humedad'] ?></td>
        <td><?= $fila['colmena_id'] ?></td>
        <td>
            <a href="index.php?controlador=monitoreo&accion=editar&id=<?= $fila['id'] ?>">Editar</a> |
            <a href="index.php?controlador=monitoreo&accion=eliminar&id=<?= $fila['id'] ?>" onclick="return confirm('¿Seguro de eliminar este registro?')">Eliminar</a>
        </td>
    </tr>
    <?php } ?>
</table>