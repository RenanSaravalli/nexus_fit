// O início vem do banco; atualizar a página não reinicia o cronômetro.
const cronometro = document.getElementById('cronometro');
const inicio = Number(cronometro.dataset.inicio);
function atualizarCronometro() {
    const segundos = Math.max(0, Math.floor((Date.now() - inicio) / 1000));
    const horas = Math.floor(segundos / 3600);
    const minutos = Math.floor((segundos % 3600) / 60);
    cronometro.textContent = [horas, minutos, segundos % 60]
        .map(numero => String(numero).padStart(2, '0')).join(':');
}
atualizarCronometro();
setInterval(atualizarCronometro, 1000);
