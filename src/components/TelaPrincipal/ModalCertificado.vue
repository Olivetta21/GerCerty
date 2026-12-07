 <template>
    <div class="modal" role="dialog" aria-modal="true" aria-label="Certificado">
        <div class="modal-content">
            <div v-if="CertCardModal.loadingModal" class="loading-indicator modal-boxes">
                <div class="spinner"> </div>
            </div>

            <div v-else class="main-modal-certs modal-boxes"> 
                <div class="mmc-header"> 
                    <h2 class="mmc-title">Certificado</h2>
                    <span class="close" role="button" tabindex="0" aria-label="Fechar" @click="CertCardModal.switchModal()" @keydown.enter="CertCardModal.switchModal()">&times;</span>
                </div>
                <div v-if="Certificados.certs" class="mmc-body">
                    <div class="mmc-body-cert scroll-blue"> 
                        <div class="mmc-bc-infs">
                            <p class="tiny1"> Código </p>
                            <p class="info1 mono"> {{ Certificados.certs[CertCardModal.cIM].id }} </p>
                        </div>

                        <div class="mmc-bc-infs">
                            <p class="tiny1"> Nome </p>
                            <p class="info1 strong"> {{ Certificados.certs[CertCardModal.cIM].nome }} </p>
                        </div>
                        
                        <div class="mmc-bc-infs">
                            <p class="tiny1"> Vencimento </p>
                            <p class="info1 mono"> {{ Certificados.certs[CertCardModal.cIM].venc }} </p>
                        </div>

                        <div v-if="Certificados.certs[CertCardModal.cIM].empresa" class="mmc-bc-infs">
                            <div class="inf-head">
                                <span class="tiny1"> Responsável RFB </span>
                                <template v-if="Certificados.certs[CertCardModal.cIM].user_is_editing_responsavel">
                                    <button type="button" class="btn-icon sm btn-quiet" title="Cancelar" aria-label="Cancelar" @click="Certificados.certs[CertCardModal.cIM].user_is_editing_responsavel = false"><AppIcon name="undo" :size="15" /></button>
                                    <button type="button" class="btn-icon sm btn-quiet" title="Salvar" aria-label="Salvar" @click="CertCardModal.saveEditingResponsavel()"><AppIcon name="save" :size="15" /></button>
                                </template>
                                <button v-else type="button" class="btn-icon sm btn-quiet" title="Editar" aria-label="Editar responsável" @click="CertCardModal.startEditingResponsavel()"><AppIcon name="edit" :size="15" /></button>
                            </div>
                            <input v-if="Certificados.certs[CertCardModal.cIM].user_is_editing_responsavel" 
                                class="info1" type="text"
                                aria-label="Responsável RFB"
                                v-model="CertCardModal.responsavel_name"
                            />
                            <p v-else class="info1" >
                                {{ Certificados.certs[CertCardModal.cIM].responsavel ? Certificados.certs[CertCardModal.cIM].responsavel : "não definido" }}
                            </p>
                        </div>
                        
                        <div class="mmc-bc-infs">
                            <p class="tiny1"> Usos </p>
                            <p class="info1 mono"> {{ Certificados.certs[CertCardModal.cIM].usos ? Certificados.certs[CertCardModal.cIM].usos : 0 }} </p>
                        </div>
                        
                        <div class="mmc-bc-infs">
                            <p class="tiny1"> Local {{ Certificados.certs[CertCardModal.cIM].emusopor ? ` / Usando: ${Certificados.certs[CertCardModal.cIM].emusopor}` : '' }} </p>
                            <div v-if="Certificados.certs[CertCardModal.cIM].localRevelado == 'carregando'" class="loading-indicator inline">
                                <div class="spinner loc-loading"> </div>
                            </div>
                            <template v-else>
                                <span v-if="Certificados.certs[CertCardModal.cIM].emusopor && Certificados.certs[CertCardModal.cIM].emusopor == Login.login" @click="Certificados.cancelaUso(CertCardModal.cIM)" ><button type="button"><AppIcon name="return" :size="15" /> Devolver</button></span>
                                <button v-else-if="!Certificados.certs[CertCardModal.cIM].localRevelado" type="button" class="info1 no_tab" @click="CertCardModal.revelarLocal()"><AppIcon name="eye" :size="15" /> Revelar Local </button>
                                <p v-if="Certificados.certs[CertCardModal.cIM].localRevelado" class="info1 strong"> {{ Certificados.certs[CertCardModal.cIM].local }} </p>
                            </template>
                        </div>
                        
                        <!--
                            <div class="mmc-bc-infs">
                                <p v-if="Main.certs[MainModal.cIM].agnd || Main.certs[MainModal.cIM].notf" class="info1 no_tab"> Cliente já notificado. </p>
                                <button v-else class="info1 no_tab" @click="MainModal.showCronAdder('NOTF')"> Notifiquei o cliente </button>
                            </div>
                            
                            <div class="mmc-bc-infs">
                                <p v-if="Main.certs[MainModal.cIM].agnd" class="info1 no_tab"> Cliente já agendou. </p>
                                <button v-else class="info1 no_tab" @click="MainModal.showCronAdder('AGND')"> Agendei o cliente </button>
                            </div>
                        -->
                        
                        <div class="mmc-bc-infs no-rule">
                            <button type="button" class="tiny1" @click="CertCardModal.showCronAdder('PRBL')"><AppIcon name="plus" :size="15" /> Adicionar Mensagem </button>
                        </div>
                    </div>
                    <div class="mmc-crono-holder">
                        <div class="mmc-title-cont">
                            <h2 class="mmc-title">Cronograma</h2>
                            <div class="versao-nav">
                                <button type="button" class="btn-icon sm" title="Versão anterior" aria-label="Versão anterior" @click="CertCardModal.changeVersaoReOpen(CertCardModal.cIM, false)"><AppIcon name="back" :size="15" /></button>
                                <span class="mono versao"> {{ Certificados.certs[CertCardModal.cIM].versao }} </span>
                                <button type="button" class="btn-icon sm" title="Próxima versão" aria-label="Próxima versão" @click="CertCardModal.changeVersaoReOpen(CertCardModal.cIM, true)"><AppIcon name="next" :size="15" /></button>
                            </div>
                        </div>

                        <div v-if="CertCardModal.loadingModalCron" class="loading-indicator">
                            <div class="spinner"> </div>
                        </div>
                        <p v-else-if="!Certificados.certs[CertCardModal.cIM].crono" class="tiny1 crono-empty"> Nenhum cronograma para este certificado… </p>
                        <div v-else class="mmc-body-cron scroll-blue ">
                            <div :class="['mmc-body-cron-cron', cron.type]" v-for="(cron) in Certificados.certs[CertCardModal.cIM].crono" :key="cron"> 
                                <div class="cron-head">
                                    <p class="info1 no_tab cron-type">{{ {
                                        "AGND": "Agendou", 
                                        "NOTF": "Notificou", 
                                        "REVL": "Visualizou", 
                                        "PRBL": "Mensagem", 
                                        "DVLV": "Devolveu"
                                    } [cron.type] ?? cron.type }}</p>
                                    <p class="close sm" role="button" tabindex="0" aria-label="Excluir" v-if="!['REVL', 'DVLV'].includes(cron.type) && cron.ulogin == Login.login" @click="CertCardModal.deleteCronograma(cron.id)" @keydown.enter="CertCardModal.deleteCronograma(cron.id)"> &times; </p>
                                </div>
                                <p class="tiny1 nota">{{ cron.nota }}</p>
                                <p class="tiny1 cron-meta"><span>{{ cron.user }}</span> <span class="mono">{{ cron.data }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-else> Índice inexistente! </div>
            </div>
            <div v-if="CertCardModal.isCronAdderVisible" class="modfSomething modal-boxes">
                <div class="ms-header-cont">
                    <div class="ms-h-title">
                        {{ {
                            "AGND": "Agendamento", 
                            "NOTF": "Notificando", 
                            "PRBL": "Mensagem", 
                        } [CertCardModal.cronTitulo] ?? CertCardModal.cronTitulo }}
                    </div>
                    <div class="close" role="button" tabindex="0" aria-label="Fechar" @click="CertCardModal.closeCronAdder()" @keydown.enter="CertCardModal.closeCronAdder()"> &times; </div>
                </div>
                <div class="ms-body-cont">
                    <textarea v-model="CertCardModal.cronNota" class="ms-b-nota" name="nota" aria-label="Mensagem" placeholder="Digite algo" required> </textarea>
                </div>
                <div class="ms-footer-cont">
                    <button type="button" class="ms-f cancel" @click="CertCardModal.closeCronAdder()"> cancelar </button>
                    <button type="button" class="ms-f confirm btn-primary" @click="CertCardModal.addCronograma()"> confirmar </button>
                </div>
            </div>
        </div>           
    </div>
</template>

<script>

import Login from '../../frontend/scripts/Janelas/login/Login';
import CertCardModal from '../../frontend/scripts/Janelas/certificados/CertCardModal';
import Certificados from '../../frontend/scripts/Janelas/certificados/Certificados';
import AppIcon from '../AppIcon.vue';

export default {
    components: { AppIcon },
    data() {
        return {
            Login,
            Certificados,
            CertCardModal
        };
    }
}
</script>

<style scoped>

</style>
