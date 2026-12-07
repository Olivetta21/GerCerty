<template>
	<div id="pagecontainer" :class="['page', Certificados.opcaoVisivel?'':'nooptions']">
		<transition name="page" mode="out-in">
            <ModalCertificado v-if="CertCardModal.isModalVisible" />
		</transition>
		<transition name="page" mode="out-in">
            <ModalEnviarWhatsapp v-if="EnviarWhatsModal.isModalVisible" />
		</transition>

        <div class="page-head">
            <h1>Certificados</h1>
            <span v-if="!Certificados.loadingCert && Certificados.certs.length > 0" class="muted result-count">
                <span class="mono">{{ Certificados.certs.length }}</span> resultados
            </span>
        </div>

        <form @submit.prevent id="pesquisacert" class="soft-panel">
            <button type="button" class="search-mode" @click="Certificados.swTypeSearch()" title="Trocar tipo de pesquisa">
                <AppIcon name="sort" :size="16" /> {{ Certificados.typeSearchNome }}
            </button>
            <div v-if="Certificados.typeSearch == 0" id="textCertSearch">
                <input type="text" aria-label="Nome do Certificado" placeholder="Nome do Certificado" v-model="Certificados.nomeCert">
            </div>	
            <div v-else-if="Certificados.typeSearch == 1" id="intervData">
                <p class="itvd A"> Intervalo de </p>
                <input class="itvd B" 
                    type="date" 
                    aria-label="Data inicial"
                    v-model="Certificados.startDate"
                    placeholder="Selecione uma data"
                />
                <p class="itvd C"> a </p>
                <input class="itvd D" 
                    type="date" 
                    aria-label="Data final"
                    v-model="Certificados.endDate"
                    placeholder="Selecione uma data"
                />
            </div>
            <div v-if="Certificados.typeSearch == 2" id="textCertSearch">
                <input type="text" aria-label="Codigos dos Certificados" placeholder="Codigos dos Certificados" v-model="Certificados.codiCert">
            </div>
            <div v-else-if="Certificados.typeSearch == 3" id="textCertSearch">
                <input type="text" aria-label="Nome do usuário que está usando" placeholder="Nome do usuário que está usando" v-model="Certificados.usandoNome">
            </div>
            <button type="submit" class="itvd E btn-primary" @click="Certificados.setCertificados()" :disabled="Certificados.loadingCert">
                <AppIcon name="search" :size="16" /> {{ Certificados.loadingCert ? "Espere..." : "Pesquisar" }}
            </button>
            <button v-if="Certificados.certs.length > 0" type="button" class="btn-csv" @click="objArrToCSV2(Certificados.certs)" title="Exportar CSV">
                <AppIcon name="download" :size="16" /> CSV
            </button>
        </form>

        
        <div id="listacertholder" class="soft-panel">
            <div v-if="Certificados.loadingCert" class="loading-indicator">
                <div class="spinner"> </div>
            </div>
            <div v-else id="listacert" class="scroll-brown">
                <table>
                    <thead class="sortable">
                        <tr>
                            <th @click="Certificados.sortCertBy('id')">Código</th>
                            <th @click="Certificados.sortCertBy('usos')" class="num-col">Usos</th>
                            <th @click="Certificados.sortCertBy('nome')" class="col-fit-content">Nome</th>
                            <th @click="Certificados.sortCertBy('venc')">Vencimento</th>
                            <th @click="Certificados.sortCertBy('local')" id="thAgend">Local</th>
                            <th @click="Certificados.sortCertBy('info')" id="thNotfi">Info</th>
                            <th @click="Certificados.sortCertBy('avisar')" id="thAlert">Avisar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(crt, index) in Certificados.certs" :key="index" class="clickable" @dblclick="CertCardModal.openCertificado(index)">
                            <td class="mono cell-code" @click="console.log(crt)"> {{ crt.id }} </td>
                            <td class="mono num-col"> {{ crt.usos ? crt.usos : 0 }} </td>
                            <td class="col-fit-content cell-name"> {{ crt.nome }} </td>
                            <td class="cell-venc">
                                <span class="mono">{{ crt.venc }}</span>
                                <span :class="['days', 'mono', daysToExpire(crt.venc) < 0 ? 'is-past' : daysToExpire(crt.venc) < 40 ? 'is-soon' : '']">{{ daysToExpire(crt.venc) }} d</span>
                            </td>
                            <td class="cell-local"> 
                                <span v-if="crt.localRevelado == 'carregando'" class="loading-indicator inline"><div class="spinner loc-loading"> </div></span>
                                <template v-else>
                                    <span v-if="crt.emusopor && crt.emusopor == Login.login" @click="Certificados.cancelaUso(index)" ><button type="button" class="btn-icon sm" title="Devolver" aria-label="Devolver"><AppIcon name="return" :size="15" /></button></span>
                                    <span v-else-if="!crt.localRevelado" @click="CertCardModal.helper_revelarLocal_semAbrirModal(index)"><button type="button" class="btn-icon sm" title="Revelar local" aria-label="Revelar local"><AppIcon name="eye" :size="15" /></button></span>                                    
                                    <span class="local-text">{{crt.local == 'escondido' ? '' : crt.local}} <span v-if="crt.emusopor" class="muted">{{ ` / Usando: ${crt.emusopor}` }}</span></span>
                                </template>
                            </td>
                            <td class="cell-tags">
                                <span v-if="crt.agnd > 0" class="tag is-on">Agendado</span>
                                <span v-if="crt.prbl > 0" class="tag is-warn">Aviso</span>
                            </td>
                            <td class="cell-tags"> 
                                <span v-if="crt.notf > 0 || crt.agnd > 0" class="tag">Notificado</span>
                                <button v-if="daysToExpire(crt.venc) < 40" type="button" class="btn-icon sm" title="Enviar WhatsApp" aria-label="Enviar WhatsApp" @click="EnviarWhatsModal.open(crt)"><AppIcon name="phone" :size="15" /></button>
                            </td>
                        </tr>
                        <tr v-if="!Certificados.certs.length">
                            <td colspan="7" class="empty"> Nenhum certificado listado. Pesquise por nome, vencimento ou código acima. </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

		
	</div>
</template>

<script>
import { addToast } from '../frontend/scripts/toastNotification';
import { daysToExpire } from '../frontend/scripts/utils';

import Certificados from '../frontend/scripts/Janelas/certificados/Certificados';
import CertCardModal from '../frontend/scripts/Janelas/certificados/CertCardModal';

import ModalCertificado from './TelaPrincipal/ModalCertificado.vue';
import router from '../router';

import { prepareObjArrToCSV, generateCSV } from '../frontend/scripts/utils';
import ModalEnviarWhatsapp from './TelaPrincipal/ModalEnviarWhatsapp.vue';
import EnviarWhatsModal from '@/frontend/scripts/Janelas/certificados/EnviarWhatsModal';
import Login from '@/frontend/scripts/Janelas/login/Login';
import AppIcon from './AppIcon.vue';

export default {
	data() {
		return {
            tour: null,
            router,

            Login,
            Certificados,
                CertCardModal,
                EnviarWhatsModal,


		};
	},
    methods: {
        addToast,
        daysToExpire,

        
        objArrToCSV2(a){
            let newObjects = [];

            const titulo = {
                id: "Codigo",
                usos: "Usos",
                nome: "Nome",
                venc: "Vencimento",
                notf: "Notificado",
                agnd: "Agendado",
                prbl: "Avisos",
            };

            a.forEach(e => {
                newObjects.push({
                    id: e.id,
                    usos: e.usos ? e.usos : 0,
                    nome: e.nome,
                    venc: e.venc,
                    notf: e.notf ? "Sim": "",
                    agnd: e.agnd ? "Sim": "",
                    prbl: e.prbl ? "Sim": "",
                });
            });


            const str_body = prepareObjArrToCSV(newObjects, titulo);

            generateCSV(str_body, "CertificadosFiltrados");
        },
    },
    components: {
        ModalCertificado,
        ModalEnviarWhatsapp,
        AppIcon
    },
};
</script>

<style>
@import '../../src/frontend/styles/mainpage.css';  /* mainpage */
@import '../../src/frontend/styles/variables.css';  /* mainpage */
</style>


