document.addEventListener('DOMContentLoaded', function () {
    sendAjaxRequest('put', `${window.location.pathname}/accessed`, {}, function () {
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