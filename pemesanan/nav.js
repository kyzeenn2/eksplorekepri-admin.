document.querySelectorAll('.modal form[action="#"]').forEach(function (form) {
    form.addEventListener("submit", function (event) {
      event.preventDefault();
      if (!form.checkValidity()) { form.reportValidity(); return; }

      var modal = form.closest(".modal");
      if (!modal) return;

      var message;
      if (modal.id.indexOf("tambah-") === 0) {
        message = ADD_LABELS[modal.id] || "Data berhasil ditambahkan.";
      } else {
        var id = editedId(modal);
        message = id ? id + " berhasil diperbarui." : "Data berhasil diperbarui.";
      }

      closeModal(modal);
      showToast(message, "success");
    });
  });