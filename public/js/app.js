function encodeForAjax(data) {
  if (data == null) return null;
  return Object.keys(data).map(function(k){
    return encodeURIComponent(k) + '=' + encodeURIComponent(data[k])
  }).join('&');
}

function sendAjaxRequest(method, url, data, handler) {
  let request = new XMLHttpRequest();

  request.open(method, url, true);
  request.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
  request.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
  request.addEventListener('load', handler);
  request.send(encodeForAjax(data));
}

function createToastNotification(success, msg) {
  let toast = document.getElementById('notification');
  if (toast) toast.remove();

  let type = document.createElement('article');
  if (success) {
    type.classList.add('success');
    type.innerHTML += `<i class="material-symbols-outlined green"> check_circle </i>`;
  }
  else {
    type.classList.add('error');
    type.innerHTML += `<i class="material-symbols-outlined red"> error </i>`;
  }
  type.innerHTML += `<p>${msg}</p>
                     <div class="notification-progress"></div>`;

  toast = document.createElement('section');
  toast.id = 'notification';

  toast.append(type);

  const mainHeader = document.querySelector('main > header');
  mainHeader.insertAdjacentElement('afterend', toast);
}

document.addEventListener('DOMContentLoaded', function () {
  const actions = document.querySelectorAll('.confirm-action ')

  let interval
  const progressBar = document.createElement("div")
  progressBar.classList.add("notification-progress")
  actions.forEach((action) => {
    action.addEventListener("click", async (elem) => {
      if (action.classList.contains("wait")) {
        elem.preventDefault()
        actions.forEach((others) => {
          if (others !== action) {
            changeButtonText(others)
          }
        })
      }
      else if (action.classList.contains("confirm-action")) {
        elem.preventDefault()
        actions.forEach((others) => {
          if (others !== action) {
            changeButtonText(others)
          }
        })
        action.innerHTML += "Are you sure?"
        action.classList.add("wait")
        action.parentElement.appendChild(progressBar)
        action.style.width = "100%"
        await new Promise(r => setTimeout(r, 300))
        action.classList.remove("wait")
        action.classList.remove("confirm-action")
        interval = setInterval(function() { changeButtonText(action)  }, 2700)
      }
    })})

  function changeButtonText(currAction)
  {
    if (!currAction.classList.contains("confirm-action")){
      currAction.innerHTML = currAction.innerHTML.replace("Are you sure?", "")
      currAction.classList.add("confirm-action")
      clearInterval(interval)
      currAction.parentElement.removeChild(progressBar)
      currAction.style.width = "auto"
    }
  }
});
  