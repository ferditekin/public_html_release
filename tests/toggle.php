<script type="text/javascript">
var rowVisible = true;
function toggleDisplay(tbl) {
   var tblRows = tbl.rows;
   for (let i = 0; i < tblRows.length; i++)
   {
      if (tblRows[i].className != "CreateEventboardHead")
      {
         tblRows[i].style.display = (rowVisible) ? "none" : "";
      }
   }
   rowVisible = !rowVisible;
}
</script>