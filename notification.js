document.addEventListener("DOMContentLoaded", function () {
    const bell = document.getElementById('notification-bell');
    const box = document.getElementById('notification-box');

    bell.addEventListener('click', function () {
        box.classList.toggle('hidden');
    });

    document.addEventListener('click', function (event) {
        if (!bell.contains(event.target) && !box.contains(event.target)) {
            box.classList.add('hidden');
        }
    });
});
