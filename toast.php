<!-- GLOBAL TOAST SYSTEM -->
<div id="globalToast" class="toast align-items-center text-bg-dark border-0 position-fixed bottom-0 end-0 m-3" style="z-index:9999;">
    <div class="d-flex">
        <div class="toast-body" id="globalToastMessage"></div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
    </div>
</div>

<script>
function showToast(message, type = "dark") {
    let toastEl = document.getElementById("globalToast");
    let messageEl = document.getElementById("globalToastMessage");

    messageEl.innerText = message;

    // update color dynamically
    toastEl.className =
        "toast align-items-center text-bg-" + type +
        " border-0 position-fixed bottom-0 end-0 m-3";

    let toast = new bootstrap.Toast(toastEl);
    toast.show();
}
</script>