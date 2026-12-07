<template>
    <div id="tela-navegador" class="page">
        <div class="page-head">
            <h1>Início</h1>
        </div>

        <div class="inicio-grid">
            <div class="card" role="link" tabindex="0" @click="$router.push('certificados')" @keydown.enter="$router.push('certificados')">
                <div class="card-art" style="background-image: url('/api/imagens/certificado.png');"></div>
                <button type="button" tabindex="-1">Certificados</button>
            </div>

            <div class="card" role="link" tabindex="0" @click="$router.push('contatos') " @keydown.enter="$router.push('contatos')">
                <div class="card-art" style="background-image: url('/api/imagens/telefone.png');"></div>
                <button type="button" tabindex="-1">Contatos</button>
            </div>
        </div>

    </div>
</template>

<script>

export default {
    name: 'TelaInicio'
}
</script>

<style scoped>
    #tela-navegador {
        overflow: auto;
    }

    .inicio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(min(100%, 240px), 1fr));
        gap: var(--space-md);
        max-width: 760px;
    }

    .card {
        display: flex;
        flex-direction: column;
        border: var(--rule-hair) solid var(--color-rule);
        border-radius: var(--radius-card);
        background: var(--color-surface);
        overflow: hidden;
        cursor: pointer;
        transition: transform var(--dur-short) var(--ease-out), box-shadow var(--dur-short) var(--ease-out), border-color var(--dur-short) var(--ease-out);
    }

    .card:hover {
        transform: translateY(-2px);
        border-color: var(--color-muted);
        box-shadow: var(--shadow-card);
    }

    .card:focus-visible {
        outline: 3px solid var(--color-focus);
        outline-offset: 2px;
        transition: none;
    }

    .card-art {
        aspect-ratio: 4 / 3;
        background-color: var(--color-paper-2);
        background-size: 55%;
        background-repeat: no-repeat;
        background-position: center;
    }

    .card button {
        justify-content: flex-start;
        min-height: 52px;
        border: 0;
        border-top: var(--rule-hair) solid var(--color-rule);
        border-radius: 0;
        background: transparent;
        font: 700 var(--text-lg)/1 var(--font-display);
        letter-spacing: var(--tracking-display);
        pointer-events: none;
    }
</style>
