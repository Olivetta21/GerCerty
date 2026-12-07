<template>
    <div id="cabecalhoo">
        <header id="cabecalho-hori">
            <div class="bar-start">
                <button v-if="!menuVisible" type="button" class="btn-quiet btn-icon" aria-label="Abrir menu" @click="menuVisible = !menuVisible">
                    <AppIcon name="menu" />
                </button>
                <span class="wordmark">Certificados</span>
            </div>
            <div class="bar-end">
                <div class="user-name"> {{ Login.USERNAME }}</div>
                <button type="button" class="btn-quiet" @click="router.push({ name: 'login' })">
                    <AppIcon name="logout" :size="16" /> Sair
                </button>
            </div>
        </header>
        <div id="conteudo">
            <nav id="cabecalho-vert" v-if="menuVisible" aria-label="Navegação principal">
                <p class="rail-head">
                    <span class="rail-label">Menu</span>
                    <span class="close" role="button" tabindex="0" aria-label="Fechar menu"
                          @click="menuVisible = !menuVisible"
                          @keydown.enter="menuVisible = !menuVisible"> &times; </span>
                </p>
                <button type="button" :class="navClass('inicio')" @click="router.push({ name: 'inicio' })" > Inicio </button>
                <button type="button" :class="navClass('certificados')" @click="router.push({ name: 'certificados' })" > Certificados </button>
                <button type="button" :class="navClass('pagamentos')" v-if="Login.verifPerm(3)" @click="router.push({ name: 'pagamentos' })" > Pagamentos </button>
                <button type="button" :class="navClass('relatorios')" v-if="Login.verifPerm(4) || Login.verifPerm(5)" @click="router.push({ name: 'relatorios' })" > Relatórios </button>
                <button type="button" :class="navClass('vendas')" v-if="Login.verifPerm(1)" @click="router.push({ name: 'vendas' })" > Vendas </button>
                <button type="button" :class="navClass('sistema')" v-if="Login.verifPerm(12)" @click="router.push({ name: 'sistema' })" > Sistema </button>
                <button type="button" :class="navClass('contatos')" @click="router.push({ name: 'contatos' })" > Contatos </button>

                <div class="rail-notif">
                    <span class="rail-label">Atividade recente</span>
                    <div id="hnotifcont" class="scroll-brown">
                        <p v-for="(notif, index) in Certificados.notifications" :key="index" class="hnotif"> {{ notif }} </p>
                        <p v-if="!Certificados.notifications.length" class="hnotif-empty"> Nada por aqui ainda. </p>
                    </div>
                </div>
            </nav>
            <main id="pagina">
                <router-view/>
            </main>
        </div>
    </div>
</template>

<script>
import Certificados from '../frontend/scripts/Janelas/certificados/Certificados';
import Login from '../frontend/scripts/Janelas/login/Login';
import router from '../router';
import AppIcon from './AppIcon.vue';

export default {
  components: { AppIcon },
  data() {
    return {
        router,
        Login,
        Certificados,
        menuVisible: true
    };
  },
  methods: {
    navClass(name) {
        return ['nav-link', { 'is-current': this.$route.name === name }];
    }
  }
};
</script>

<style scoped>
    #cabecalhoo {
        display: flex;
        flex-direction: column;
        width: 100%;
        height: 100%;
    }

    #cabecalho-hori {
        flex: 0 0 var(--bar-h);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: var(--space-sm);
        padding: 0 var(--space-md);
        background: var(--color-band);
        color: var(--color-band-ink);
    }

    #cabecalho-hori button {
        color: var(--color-band-ink);
        border-color: transparent;
        background: transparent;
    }
    #cabecalho-hori button:hover { background: var(--color-band-2); }
    #cabecalho-hori button:focus-visible { outline-color: var(--color-highlight); }

    .bar-start, .bar-end {
        display: flex;
        align-items: center;
        gap: var(--space-xs);
        min-width: 0;
    }

    .wordmark {
        font: 700 var(--text-lg)/1 var(--font-display);
        letter-spacing: var(--tracking-display);
        color: var(--color-band-ink);
        padding-left: var(--space-xs);
        display: inline-flex;
        align-items: center;
        gap: var(--space-xs);
    }

    .wordmark::before {
        content: "";
        width: 10px;
        height: 10px;
        border-radius: 2px;
        background: var(--color-highlight);
    }

    .user-name {
        color: var(--color-band-muted);
        font-size: var(--text-sm);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #conteudo {
        flex: 1 1 auto;
        display: flex;
        min-height: 0;
        position: relative;
    }

    #cabecalho-vert {
        flex: 0 0 var(--rail-w);
        display: flex;
        flex-direction: column;
        gap: var(--space-3xs);
        padding: var(--space-sm);
        background: var(--color-paper-2);
        border-right: var(--rule-hair) solid var(--color-rule);
        min-height: 0;
    }

    .rail-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 0 var(--space-xs) var(--space-sm);
    }

    .rail-label {
        color: var(--color-muted);
        font: 500 var(--text-xs)/1.3 var(--font-body);
    }

    .nav-link {
        justify-content: flex-start;
        width: 100%;
        min-height: 38px;
        padding: 0 var(--space-sm);
        border-color: transparent;
        background: transparent;
        color: var(--color-ink-2);
        font-weight: 500;
    }
    .nav-link:hover {
        background: var(--color-paper-3);
        border-color: transparent;
        color: var(--color-ink);
    }
    .nav-link.is-current {
        background: var(--color-surface);
        border-color: var(--color-rule);
        color: var(--color-accent-deep);
        box-shadow: inset 3px 0 0 var(--color-highlight-deep);
    }

    .rail-notif {
        display: flex;
        flex-direction: column;
        gap: var(--space-xs);
        flex: 1 1 auto;
        min-height: 0;
        margin-top: var(--space-md);
        padding: var(--space-md) var(--space-sm) 0;
        border-top: var(--rule-hair) solid var(--color-rule);
    }

    #hnotifcont {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
        gap: var(--space-2xs);
        scrollbar-width: none;
    }

    .hnotif {
        padding: var(--space-xs) var(--space-sm);
        border-radius: var(--radius-input);
        background: var(--color-surface);
        color: var(--color-ink-2);
        font-size: var(--text-xs);
        line-height: 1.45;
    }

    .hnotif-empty {
        color: var(--color-muted);
        font-size: var(--text-xs);
    }

    #pagina {
        flex: 1 1 auto;
        min-width: 0;
        overflow: auto;
    }

    @media (max-width: 60rem) {
        #cabecalho-vert {
            position: absolute;
            inset: 0 auto 0 0;
            z-index: var(--z-sticky);
            width: min(var(--rail-w), 85%);
            box-shadow: var(--shadow-lift);
        }
        .user-name { max-width: 40vw; }
    }
</style>
