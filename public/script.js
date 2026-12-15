$(function () {
  $('input[name="usn"]').on('blur', function () {
    this.value = this.value.trim().toUpperCase();
  });
  $('input[name="phone"]').on('input', function () {
    this.setCustomValidity(/^\d{10}$/.test(this.value) ? '' : 'Enter 10 digits without spaces.');
  });
  $('#print').on('click', function () {
    window.print();
  });
});
