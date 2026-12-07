 <template>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Enviar para o WhatsApp">
        <div class="modal-content whats-modal">
            <div class="main-modal-certs modal-boxes"> 
                <div class="mmc-header"> 
                    <h2 class="mmc-title">Enviar para o WhatsApp</h2>
                    <span class="close" role="button" tabindex="0" aria-label="Fechar" @click="EnviarWhatsModal.close()" @keydown.enter="EnviarWhatsModal.close()">&times;</span>
                </div>
                <div class="mmc-body single">
                    <div class="mmc-body-cert"> 
                        <div class="mmc-bc-infs">
                            <p class="tiny1"> Cliente </p>
                            <p class="info1 strong"> {{ EnviarWhatsModal.certificado.nome }} </p>
                        </div>

                        <div v-if="EnviarWhatsModal.certificado.telefone_whatsapp" class="numero-whats numero-principal" role="button" tabindex="0"
                             @click="(EnviarWhatsModal.certificado.telefone_whatsapp && EnviarWhatsModal.sendWhats())"
                             @keydown.enter="(EnviarWhatsModal.certificado.telefone_whatsapp && EnviarWhatsModal.sendWhats())">
                            <AppIcon name="phone" :size="20" />
                            <p class="numero-definido"> Notificar <span class="mono">{{ EnviarWhatsModal.certificado.telefone_whatsapp }}</span> </p>
                        </div>
                        
                        <div class="pesq-change-num">
                            <p class="info1" role="button" tabindex="0" @click="trocar_numero_visible = !trocar_numero_visible" @keydown.enter="trocar_numero_visible = !trocar_numero_visible" v-if="!trocar_numero_visible"> Definir Numero </p>
                            <p class="info1" role="button" tabindex="0" @click="outros_numeros_visible = !outros_numeros_visible" @keydown.enter="outros_numeros_visible = !outros_numeros_visible" v-if="!outros_numeros_visible"> Procurar Numeros </p>
                        </div>
                    </div>
                    <div class="mmc-crono-holder" v-if="outros_numeros_visible">    
                        <div class="mmc-title-cont">
                            <h2 class="mmc-title">Outros possíveis números do cliente</h2>
                            <span class="close" role="button" tabindex="0" aria-label="Ocultar" @click="outros_numeros_visible = !outros_numeros_visible" @keydown.enter="outros_numeros_visible = !outros_numeros_visible">&times;</span>
                        </div>
                        <p v-if="!EnviarWhatsModal.numeros.length" class="tiny1 crono-empty"> Nenhum número encontrado para este cliente… </p>
                        <div v-else class="mmc-body-cron numeros-list scroll-blue ">
                            <div :class="['mmc-body-cron-cron', 'numero-item']" v-for="(num, index) in EnviarWhatsModal.numeros" :key="index"> 
                                <div class="numero-top">
                                    <p class="tiny1 mono"> {{ num.id }} / {{ num.prioridade }} </p>
                                    <p class="tiny1 numero-id-and-pri" role="button" tabindex="0" @click="EnviarWhatsModal.setCertNumber(num.numero)" @keydown.enter="EnviarWhatsModal.setCertNumber(num.numero)"> <span> definir </span></p>
                                </div>
                                <p class="tiny1"> {{ num.cliente }} </p>
                                <p class="info1 numero-whats" role="button" tabindex="0" @click="EnviarWhatsModal.sendWhats(num.numero)" @keydown.enter="EnviarWhatsModal.sendWhats(num.numero)"> <span class="mono">{{ num.numero }}</span> <span class="notificar">Notificar</span></p>
                                <p class="tiny1 muted"> Informado por: {{ num.original }} </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>            
            <div v-if="trocar_numero_visible" class="modfSomething modal-boxes">
                <div class="ms-header-cont">
                    <div class="ms-h-title"> Digite o telefone do cliente </div>
                    <div class="close" role="button" tabindex="0" aria-label="Fechar" @click="trocar_numero_visible = false" @keydown.enter="trocar_numero_visible = false"> &times; </div>
                </div>
                <div class="ms-body-cont novo-numero">
                    <input type="tel" class="ms-b-nota" name="numero" autocomplete="tel" aria-label="Telefone" placeholder="numero" required v-model="novo_numero">
                    <button type="button" class="ms-f confirm btn-primary" @click="EnviarWhatsModal.setCertNumber(novo_numero)"> Definir </button>
                </div>
            </div>
        </div>           
    </div>
</template>

<script>

import EnviarWhatsModal from '@/frontend/scripts/Janelas/certificados/EnviarWhatsModal';
import Login from '../../frontend/scripts/Janelas/login/Login';
import AppIcon from '../AppIcon.vue';

export default {
    components: { AppIcon },
    data() {
        return {
            Login,
            EnviarWhatsModal,
            
            trocar_numero_visible: false,
            outros_numeros_visible: false,

            novo_numero: "",

        };
    }
}
</script>

<style scoped>
.whats-modal { max-width: 560px; }

.numero-whats {
    display: flex;
    align-items: center;
    gap: var(--space-sm);
    cursor: pointer;
    transition: background-color var(--dur-micro) var(--ease-out), border-color var(--dur-micro) var(--ease-out);
}
.numero-whats:focus-visible, .pesq-change-num p:focus-visible, .numero-id-and-pri:focus-visible {
    outline: 3px solid var(--color-focus);
    outline-offset: 2px;
    transition: none;
}

.numero-principal {
    margin: var(--space-sm) 0;
    padding: var(--space-lg);
    border-radius: var(--radius-card);
    background: var(--color-accent);
    color: var(--color-accent-ink);
}
.numero-principal:hover { background: var(--color-accent-deep); }

.numero-definido {
    font: 500 var(--text-lg)/1.2 var(--font-body);
}

.pesq-change-num {
    display: flex;
    flex-wrap: wrap;
    gap: var(--space-xs);
    margin-top: var(--space-sm);
}

.pesq-change-num p {
    display: inline-flex;
    align-items: center;
    min-height: var(--control-h);
    margin: 0;
    padding: 0 var(--space-md);
    border: var(--rule-hair) solid var(--color-rule);
    border-radius: var(--radius-input);
    background: var(--color-surface);
    font-weight: 500;
    cursor: pointer;
    transition: background-color var(--dur-micro) var(--ease-out);
}
.pesq-change-num p:hover { background: var(--color-paper-2); }

.numeros-list { display: grid; gap: var(--space-xs); }

.numero-item { display: grid; gap: var(--space-2xs); }

.numero-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--space-xs);
}

.numero-id-and-pri {
    padding: var(--space-3xs) var(--space-sm);
    border-radius: var(--radius-pill);
    background: var(--color-paper-2);
    color: var(--color-accent-deep);
    font-weight: 500;
    cursor: pointer;
}
.numero-id-and-pri:hover { background: var(--color-accent-soft); }

.numero-item .numero-whats {
    justify-content: space-between;
    margin: 0;
    padding: var(--space-xs) var(--space-sm);
    border: var(--rule-hair) solid var(--color-rule);
    border-radius: var(--radius-input);
    background: var(--color-surface);
}
.numero-item .numero-whats:hover { border-color: var(--color-accent); }
.numero-item .notificar { color: var(--color-accent-deep); font-size: var(--text-xs); font-weight: 500; }

.novo-numero {
    display: flex;
    gap: var(--space-xs);
    align-items: stretch;
}
.novo-numero input { flex: 1 1 auto; min-height: var(--control-h); height: auto; }
</style>
