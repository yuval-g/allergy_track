function toggle_symptom(val, cb) {
    if (parseInt( val ) === 0 ) {
        //cb.value = "1";
        document.getElementById('symptom_tr').style.display = "none";
    } else {
        //cb.value = "0";
        document.getElementById('symptom_tr').style.display = "table-row";
    }
}

function toggle_conclusion(row_id) {
    var id = 'conclusion_' + row_id;
    var row = document.getElementById(id);
    if (row.style.display === "none") {
        row.style.display = "table-row";
    } else {
        row.style.display = "none";
    }
}