(function () {
  let activeToastTimer = null;

  function getToastElements() {
    return {
      toast: document.getElementById("toast"),
      toastMessage: document.getElementById("toastMessage"),
    };
  }

  window.showToast = function (message, duration = 3000, type = "success") {
    const { toast, toastMessage } = getToastElements();
    if (!toast || !toastMessage) return;

    if (activeToastTimer) {
      clearTimeout(activeToastTimer);
    }

    toast.classList.remove("toast-success", "toast-error", "show");
    toast.classList.add(type === "error" ? "toast-error" : "toast-success");
    toastMessage.textContent = message;

    // Force reflow so the animation restarts cleanly when the toast is triggered rapidly.
    void toast.offsetWidth;
    toast.classList.add("show");

    activeToastTimer = window.setTimeout(() => {
      toast.classList.remove("show");
    }, duration);
  };

  window.showSuccessToast = function (message, duration = 3000) {
    window.showToast(message, duration, "success");
  };

  window.showErrorToast = function (message, duration = 4000) {
    window.showToast(message, duration, "error");
  };
})();
