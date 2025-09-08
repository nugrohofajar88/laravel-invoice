window.numberToCurrency = function (x) {
    x = x.toString().replace(/\B(?<!\,\d*)(?=(\d{3})+(?!\d))/g, ".");

    return x;
}

window.isDecimal = function (evt, obj) {
    var charCode = (evt.which) ? evt.which : event.key
    var value = $(obj).val();
    var dotcontains = value.indexOf(".") != -1;
    if (dotcontains)
        if (charCode == 46) return false;
    if (charCode == 46) return true;
    if (charCode > 31 && (charCode < 48 || charCode > 57))
        return false;
    return true;
}

