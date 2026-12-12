const nome = document.getElementById("nome");
const menu = document.getElementById("menu");
const exit = document.getElementById("exit");
const edit = document.getElementById("edit");
const logout = document.getElementById('logout')
const url = "http://localhost/projetos%2026/entulhoTV";

function falha(elemento1) {
    elemento1.classList.add("errado")
    elemento1.classList.remove("novo")
}

logout.addEventListener("click", function (e) {
    e.preventDefault()
    window.location.href = `${url}/index.html`;

})

async function nomeDinamico() {
    const r = await fetch(`${url}/api/alterar.php`, {
        method: "GET",
        credentials: "include"
    });
    const usuario = await r.json();
    nome.innerText = usuario.nome;
}

nomeDinamico();

nome.onclick = () => {
    menu.style.visibility =
        menu.style.visibility === "visible" ? "hidden" : "visible";
};

exit.onclick = () => {
    menu.style.visibility = "hidden";
};

edit.onclick = async () => {

    const fundo = document.createElement("div");
    fundo.className = "modal-fundo";

    const modal = document.createElement("div");
    modal.className = "modal-caixa";

    modal.innerHTML = `
        <form class="modal-form">
            <input id="campoNome" placeholder="Nome" class="novo" required>
            <label for="campoNome" id="label"></label>
            <input id="campoSenha" type="password" class="novo" placeholder="Nova senha">
            <button type="submit">Salvar</button>
            <button type="button" id="cancelar">Cancelar</button>
        </form>
    `;

    fundo.appendChild(modal);
    document.body.appendChild(fundo);

    document.getElementById("cancelar").onclick = () => fundo.remove();

    const r = await fetch(`${url}/api/alterar.php`, {
        method: "GET",
        credentials: "include"
    });
    const usuario = await r.json();

    const newNome = document.getElementById("campoNome")
    const newSenha = document.getElementById('campoSenha')

    newNome.value = usuario.nome;
    newSenha.value = usuario.senha;

    modal.querySelector("form").onsubmit = async (e) => {
        e.preventDefault();

        const res = await fetch(`${url}/api/alterar.php`, {
            method: "PUT",
            credentials: "include",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({
                nome: campoNome.value,
                senha: campoSenha.value
            })
        });

        const result = await res.json();

        if (result.erro === 1) {
            setTimeout(falha(newNome), 2500)
        }
        if (result.erro === 2) {
            let label = document.getElementById('label')
            label.innerText = "Nome já em uso!"
            falha(newNome)
        }


        if (result.erro === 0) {
            fundo.remove();
            nomeDinamico();
        }
    };
};
