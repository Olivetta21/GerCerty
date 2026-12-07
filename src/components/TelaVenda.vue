<template>
    <div class="vendacontainer">
        <div v-if="certsLoading" class="loading-indicator certs soft-panel">
            <div class="spinner"> </div>
        </div>    
        <div v-else class="certs soft-panel"> 
            <div class="panel-title"><h2>Certificado</h2></div>
            <form @submit.prevent class="c-head"> 
                <button type="button" @click="Venda.switchSearchType()"><AppIcon name="sort" :size="15" /> Consulta por {{ Venda.tipoConsultName }}</button>
                <input v-if="tipoConsult == 3" type="text" name="certNomePesq" id="certNomePesq" aria-label="Nome do certificado" v-model="certNomePesq">
                <button type="submit" class="btn-icon" title="Pesquisar" aria-label="Pesquisar" @click="Venda.searchCert()"><AppIcon name="search" :size="16" /></button>
            </form>
            <div class="c-table-holder scroll-brown"> 
                <div v-if="certs != null && certs.length > 0" class="c-table-cont"> 
                    <table class="c-table">
                        <thead>
                            <tr>
                                <th> Nome </th>
                                <th> Vencimento </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(c, index) in certs" :key="index" class="clickable" @click="Venda.loadInfoVenda(index)">
                                <td> {{ c.nome }} </td>
                                <td class="mono"> {{ c.vencimento }} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p v-else class="c-empty muted"> Nenhum certificado listado. Escolha o tipo de consulta e pesquise. </p>
            </div>
        </div>
        <div v-if="InfV.loading" class="loading-indicator venda soft-panel">
            <div class="spinner"></div>
        </div>
        <div v-else-if="!InfV.isVending" class="venda notvending soft-panel">
            <div> Por favor, selecione um certificado. </div>
        </div>
        <div v-else class="venda scroll-brown soft-panel">
            <section class="v-block certificado-block">
                <h2 class="v-title">Venda</h2>
                <dl class="certificado">
                    <div>
                        <dt> Nome </dt>
                        <dd>{{ InfV.certNome }}</dd>
                    </div>
                    <div>
                        <dt> Versão </dt>
                        <dd class="mono">{{ InfV.certVersao }}</dd>
                    </div>
                    <div>
                        <dt> Vencimento </dt>
                        <dd class="mono">{{ InfV.actVenc }}</dd>
                    </div>
                    <div>
                        <dt> Nota </dt>
                        <dd>{{ InfV.notaCert }}</dd>
                    </div>
                </dl>
            </section>

            <section class="v-block valores">
                <div class="field">
                    <span class="field-label"> valor venda </span>
                    <input type="number" min="0" max="999.99" step="0.01" name="aaa" id="aa1" aria-label="valor venda" placeholder="150,00" v-model="InfV.vlrDeVenda" @input="Venda.validateDecimal('vlrDeVenda')"> 
                </div>
                <div class="field">
                    <span class="field-label"> despesas </span>
                    <input type="number" min="0" max="999.99" step="0.01" name="aaa" id="aa1" aria-label="despesas" placeholder="50,00" v-model="InfV.vlrDaDespesa" @input="Venda.validateDecimal('vlrDaDespesa')"> 
                </div>
                <div class="field total">  
                    <span class="field-label"> total </span>
                    <div class="mono total-figure"> R$ {{ lucroLiquido }} </div>
                </div>
            </section>

            <section class="v-block pessoa">
                <table>
                    <thead>
                        <tr>
                            <th> Quem </th>
                            <th> Nome </th>
                            <th> Alíquota </th>
                            <th class="num"> Parte </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="InfV.vendedor != null">
                            <td class="muted"> vendedor </td>
                            <td> {{ InfV.nomeVend }} </td>
                            <td> <input type="number" min="0" max="1" step="0.01" name="aaa" id="aa1" aria-label="Aliquota Vendedor" placeholder="Aliquota Vendedor" v-model="InfV.aliqVend" @input="Venda.validateDecimal('aliqVend')"> </td>
                            <td class="num mono"> R$ {{ parteVend }} </td>
                        </tr>
                        <tr v-if="InfV.cron_agnd_id != null">
                            <td class="muted"> beneficiario </td>
                            <td> {{ InfV.nomeBene }} </td>
                            <td> <input type="number" min="0" max="1" step="0.01" name="aaa" id="aa1" aria-label="Aliquota Beneficiario" placeholder="Aliquota Beneficiario" v-model="InfV.aliqBene" @input="Venda.validateDecimal('aliqBene')"> </td>
                            <td class="num mono"> R$ {{ parteBene }} </td>
                        </tr>
                        <tr class="vempresa">
                            <td class="muted"> empresa </td>
                            <td> ORTECO </td>
                            <td></td>
                            <td class="num mono"> R$ {{ parteEmpresa }} </td>
                        </tr>
                    </tbody>
                </table>
            </section>

            <section class="v-block novos">
                <div class="field">
                    <span class="field-label">inicio vigência</span>
                    <div class="inicioVigencia"> <input type="date" name="aaa" id="aa1" aria-label="Inicio da validade" placeholder="Inicio da validade" v-model="InfV.initValid"> </div>
                </div>
                <div class="field">
                    <span class="field-label">periodo validade</span>
                    <div class="periodoVigencia"> <input type="number" name="aaa" id="aa1" aria-label="Periodo de Vigência" placeholder="Periodo de Vigência" v-model="InfV.periodoValid">  </div>
                </div>
                <div class="field">
                    <span class="field-label">final vigência</span>
                    <div class="finalVigencia mono"> {{ InfV.newVenc }} </div>
                </div>
                <div class="field">
                    <span class="field-label">local</span>
                    <div class="local"> <input type="text" name="aaa" id="aa1" aria-label="Novo Local" placeholder="Novo Local" v-model="InfV.newLoca">  </div>
                </div>
            </section>

            <div class="footer">
                <button type="button" class="cancelar"> cancelar </button>
                <button type="button" class="confirmar btn-primary" @click="Venda.vender()"> confirmar </button>
            </div>
        </div>
    </div>
</template>

<script>
import Venda from '../frontend/scripts/Janelas/venda/Venda';
import Login from '../frontend/scripts/Janelas/login/Login'
import router from '@/router';
import AppIcon from './AppIcon.vue';

//import { addToast } from '../frontend/scripts/toastNotification';


export default {
    components: { AppIcon },
    data(){
        return {
            router,
            
            InfV: Venda.InfoVenda_,

            Login,

            Venda,
            certs: Venda.certs_,
            certsLoading: Venda.certsLoading_,
            certNomePesq: Venda.certNomePesq_,
            tipoConsult: Venda.tipoConsult_
        }
    },
    computed: {
        lucroLiquido() {return (this.InfV.vlrDeVenda - this.InfV.vlrDaDespesa).toFixed(2) },
        parteBene() {return (this.lucroLiquido * this.InfV.aliqBene).toFixed(2) },
        parteVend() {return ((this.lucroLiquido - this.parteBene) * this.InfV.aliqVend).toFixed(2) },
        parteEmpresa() {return (this.lucroLiquido - this.parteBene - this.parteVend).toFixed(2)}
    }
}
</script>

<style>
@import "../frontend/styles/venda.css";
</style>