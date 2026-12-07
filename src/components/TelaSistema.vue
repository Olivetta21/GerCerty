<template>
    <div id="telasistemaholder">
        <div id="tsh-header" >
            <button type="button" class="btn-icon" title="Voltar" aria-label="Voltar" @click="router.go(-1)"><AppIcon name="back" :size="16" /></button>
            <h1> Sistema </h1>
        </div>
        <div id="tsh-opcoescont" role="tablist" aria-label="Configurar"> 
            <div role="tab" tabindex="0" :aria-selected="Sistema.configurando === 'usuarios'" :class="{ 'is-current': Sistema.configurando === 'usuarios' }"
                 @click="Sistema.configurando = 'usuarios'" @keydown.enter="Sistema.configurando = 'usuarios'"> Usuarios </div>    
            <div role="tab" tabindex="0" :aria-selected="Sistema.configurando === 'grupos'" :class="{ 'is-current': Sistema.configurando === 'grupos' }"
                 @click="Sistema.configurando = 'grupos'" @keydown.enter="Sistema.configurando = 'grupos'"> Grupos </div>
        </div>
        <div id="tsh-config" class="scroll-blue">
            <div v-if="Sistema.configurando === 'usuarios'">                
                <div class="pesquisausuariosistema soft-panel">
                    <label for="pesq-user" class="field-label"> Usuario </label>
                    <input id="pesq-user" v-model="Sistema.pesqUser" type="text" placeholder="nome do usuario" />
                    <button type="button" @click="Sistema.getUsuarios()"><AppIcon name="search" :size="15" /> pesquisar </button>
                </div>

                <div v-for="(u, uindex) in Sistema.usuariosSistemas" :key="uindex">
                    <div v-if="!u.modificandoAgora" @click="u.modificandoAgora = true" @keydown.enter="u.modificandoAgora = true" role="button" tabindex="0" class="tsh-user-row soft-panel">
                        <span>{{ u.nome }}</span>
                        <AppIcon name="edit" :size="15" />
                    </div>
                    <div v-else class="tsh-userconf soft-panel">
                        <div class="tsh-uc-cred"> 
                            <div class="field">
                                <div class="field-label"> Login </div>
                                <div class="mono"> {{ u.login }} </div>
                            </div>
                            <div class="field">
                                <div class="field-label"> Senha </div>
                                <input type="password" autocomplete="new-password" aria-label="Senha" placeholder="senha" v-model="u.senha">
                            </div>
                            <div @click="u.modificandoAgora = false" @keydown.enter="u.modificandoAgora = false" role="button" tabindex="0" aria-label="Fechar" class="close"> &times; </div>
                        </div>
                        <div class="tsh-uc-infos">
                            <div class="tsh-uc-i-input">
                                <div class="field">
                                    <div class="field-label"> Nome </div>
                                    <input type="text" aria-label="Nome" placeholder="nome do usuario" v-model="u.nome">
                                </div>
                                <div class="field">
                                    <div class="field-label"> Comissão de venda </div>
                                    <input type="text" inputmode="decimal" aria-label="Comissão de venda" placeholder="porcentagem" v-model="u.vend_comiss">
                                </div>
                                <div class="field">
                                    <div class="field-label"> Comissão de benefício </div>
                                    <input type="text" inputmode="decimal" aria-label="Comissão de benefício" placeholder="porcentagem" v-model="u.bene_comiss">
                                </div>
                                <div class="perm-buttons">
                                    <button type="button" :class="{ 'is-current': u.verPermType === 'G' }" @click="Sistema.mostrarGruposDoUsuario(uindex)"
                                            @dblclick="Sistema.loadGruposNoUsuario(uindex)"> Grupos de permissão </button>
                                    <button type="button" :class="{ 'is-current': u.verPermType === 'P' }" @click="Sistema.mostrarPermIndivDoUsuario(uindex)"
                                            @dblclick="Sistema.loadPermIndivNoUsuario(uindex)"> Permissões individuais </button>
                                </div>
                            </div>

                            <div v-if="u.verPermType === 'G'" class="tsh-uc-i-perms">
                                <div class="tsh-uc-i-p-head">
                                    Grupos de permissões
                                </div>
                                <div v-if="u.gp_perm" class="tsh-uc-i-p-body scroll-brown">
                                    <div v-for="(gp, gindex) in u.gp_perm" :key="gindex"
                                        :class="gp.integrante ? 'bg-green' : ''" 
                                        role="checkbox" tabindex="0" :aria-checked="!!gp.integrante"
                                        @click="Sistema.grupoIntegranteSwap(uindex, gindex)"
                                        @keydown.enter="Sistema.grupoIntegranteSwap(uindex, gindex)"
                                    > {{ gp.nome }} </div>
                                </div>
                            </div>
                            
                            <div v-else-if="u.verPermType === 'P'" class="tsh-uc-i-perms">
                                <div class="tsh-uc-i-p-head">
                                    Permissões individuais
                                </div>
                                <div v-if="u.pi_perm" class="tsh-uc-i-p-body scroll-brown">
                                    <div v-for="(pi, pindex) in u.pi_perm" :key="pindex"
                                        :class="pi.integrante ? 'bg-green' : ''" 
                                        role="checkbox" tabindex="0" :aria-checked="!!pi.integrante"
                                        @click="Sistema.permIndivSwap(uindex, pindex)"
                                        @keydown.enter="Sistema.permIndivSwap(uindex, pindex)"
                                    > {{ pi.perm }} </div>
                                </div>
                            </div>

                            <div v-else class="tsh-uc-i-perms">                        
                                <div class="tsh-uc-i-p-head">
                                    Permissões
                                </div>
                                <div class="tsh-uc-i-p-body scroll-brown">
                                    <div class="perm-empty"> Selecione grupos ou permissões individuais ao lado. </div>
                                </div>
                            </div>

                            <div class="tsh-uc-i-save">
                                <button type="button" class="btn-primary" @click="Sistema.salvarAlteracao(uindex)"> Salvar </button>
                            </div>
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Sistema from '@/frontend/scripts/Janelas/sistema/Sistema';
import router from '@/router';
import AppIcon from '../components/AppIcon.vue';

export default {
    components: { AppIcon },
    data() {
        return {
            router,
            Sistema,


            usuariosSistemas: Sistema.usuariosSistemas_
        }
    }
}

</script>


<style>
@import "../../src/frontend/styles/sistemapage.css";
</style>

