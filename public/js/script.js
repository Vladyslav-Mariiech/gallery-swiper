function init() {
    document.forms.create.addEventListener('submit', function (e){
        let xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function (){
            alert('hello dear friend');
            console.log(this);
        };
        xhr.open('POST', '/api/index');
        xhr.send();
        e.preventDefault();
    });
}


window.addEventListener('DOMContentLoaded', init);