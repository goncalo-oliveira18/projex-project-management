document.addEventListener('DOMContentLoaded', function () {
    sendAjaxRequest('put', `/project/${window.location.pathname.split('/')[2]}/accessed`, {}, function () {
        const data = JSON.parse(this.responseText);
        if (!data.success) {
            if (data.error) {
                createToastNotification(false, this.error);
            } else {
                createToastNotification(false, "Unknown error");
            }
        }
    });
});