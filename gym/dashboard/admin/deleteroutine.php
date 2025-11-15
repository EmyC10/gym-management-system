<?php
require '../../include/db_conn.php';
page_protect();

$msgid = $_POST['name'];
if (strlen($msgid) > 0) {
    mysqli_query($conn, "DELETE FROM timetable WHERE tid='$msgid'");
    echo "<html><head><script>alert('Rutina Eliminada Satisfactoriamente');</script></head></html>";
    echo "<meta http-equiv='refresh' content='0; url=editroutine.php'>";
} else {
    echo "<html><head><script>alert('ERROR! Eliminar Operación Insatisfactoriamente');</script></head></html>";
   echo "error".mysqli_error($conn);
}

?>