<template> 
    <div id="paymentcont" class="scroll-brown">
        <aside class="payoutsholder grid0-0">
            <div class="paybutton grid1-0b soft-panel" >
                <div class="stat">
                    <span class="field-label"> Total pagamento no período </span>
                    <span class="stat-figure mono">{{ Payment.totalPagamentos }}</span>
                </div>
                <button type="button" class="btn-icon" title="Recarregar" aria-label="Recarregar" @click="Payment.getPayouts()" :disabled="loadingPO"><AppIcon name="refresh" :size="16" /></button>
            </div>
            <div class="payoutscont scroll-brown grid1-1b soft-panel">
                <div class="panel-title"><h2>Pagamentos feitos</h2></div>
                <div v-if="loadingPO" class="loading-indicator">
                    <div class="spinner"></div>
                </div>
                <div v-else class="payoutstableholder">
                    <table>
                        <thead class="sortable">
                            <tr>
                                <th @click="Payment.sortPoBy('ID')"> ID </th>
                                <th @click="Payment.sortPoBy('DATA')"> Data </th>
                                <th @click="Payment.sortPoBy('VALOR')" class="num"> Valor </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(pay, index) in payouts" :key="index" class="payoutsinfo clickable" @click="Payment.getPaychecks(index)">
                                <td class="mono"> {{ pay.pay_id }} </td>
                                <td class="mono"> {{ pay.data }} </td>
                                <td class="num mono"> {{ pay.total }} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="payoutscont scroll-brown grid1-2b soft-panel">
                <div class="panel-title"><h2>A pagar</h2></div>
                <div class="payoutstableholder">
                    <table>
                        <thead>
                            <tr>
                                <th > Tipo </th>
                                <th > Quem </th>
                                <th class="num"> Valor </th>
                            </tr>
                        </thead>
                        <tbody v-if="pendingPays">
                            <tr v-for="(pay, index) in pendingPays" :key="index" class="payoutsinfo clickable" @click="Payment.returnPendingPay(index)">
                                <td> {{ pay.borv }} </td>
                                <td> {{ pay.login }} </td>
                                <td class="num mono"> {{ pay.valor }} </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="paybutton grid1-3b">
                <button type="button" class="btn-primary btn-confirm-pay" @click="Payment.efetuarPagamento()"> Confirmar pagamento de <span class="mono">{{ Payment.totalPendingPay }}</span></button>    
            </div>
        </aside>
        <div class="paycheckholder grid0-1">
            <div class="pcheader grid1-0">
                <button type="button" class="btn-icon" title="Voltar" aria-label="Voltar" @click="router.go(-1)"><AppIcon name="back" :size="16" /></button>
                <div class="paybutton soft-panel">
                    <div class="pcheaderdatesearch">
                        <span class="field-label"> Período de </span>
                        <input v-model="Payment.datas.in" type="date" aria-label="Início" placeholder="inicio" />
                        <span class="field-label"> a </span>
                        <input v-model="Payment.datas.fi" type="date" aria-label="Fim" placeholder="fim" />
                    </div>
                    <div class="toolbar">
                        <button type="button" @click="Payment.getPaychecks()"> Mostrar pagamentos </button>
                        <button type="button" @click="objArrToCSV2(paychecks, excelCol_pc)"><AppIcon name="download" :size="15" /> Excel </button>
                    </div>
                </div>
            </div>
            <div class="pcbody grid1-1">
                <section class="beneholder grid2-0">
                    <div class="benecont scroll-brown grid3-0 soft-panel"> 
                        <div class="panel-title"><h2>Beneficiários</h2></div>
                        <div v-if="loadingPC" class="loading-indicator">
                            <div class="spinner"></div>
                        </div>
                        <div v-else class="table-holder1"> 
                            <table class="paycheck-table">
                                <thead class="sortable">
                                    <tr class="tbl-head-head">
                                    <th @click="Payment.sortPcBy('borv')">Tipo</th>
                                    <th @click="Payment.sortPcBy('login')">Login</th>
                                    <th @click="Payment.sortPcBy('pago')">Pago</th>
                                    <th @click="Payment.sortPcBy('valor')" class="num">Valor</th>
                                    <th @click="Payment.sortPcBy('listagem')" class="num">Qnt listagem</th>
                                    <th> Listagem </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(pchk) in paychecks.filter(filtrado => filtrado.borv == 'BENE')" :key="pchk.idpc">
                                    <!-- Linha Principal -->
                                    <tr class="tbl-head-body clickable" @dblclick="Payment.moveToPendingPay(pchk.idpc)">
                                        <td> Beneficiario </td>
                                        <td>{{ pchk.login }}</td>
                                        <td><span :class="['tag', pchk.pago ? 'pchkpago is-on' : 'pchknaopago is-off']">{{ pchk.pago ? 'SIM' : 'NÃO' }}</span></td>
                                        <td class="num mono">{{ pchk.valor }}</td>
                                        <td class="num mono">{{ pchk.listagem.length }}</td>
                                        <td>
                                        <button type="button" class="btn-quiet" @click="Payment.toggleExpand(pchk.idpc)">
                                            {{ pchk.expand ? 'Colapsar' : 'Expandir' }}
                                        </button>
                                        </td>
                                    </tr>
                                    <!-- Linha Expandida -->
                                    <tr v-if="pchk.expand" class="expanded-row">
                                        <td colspan="6">
                                        <div class="bene-listagem-cont">
                                            <div class="bene-listagem scroll-brown">
                                                <div class="table-container">
                                                    <table>
                                                        <thead>
                                                            <tr class="tbl-lista-head">
                                                                <th> Venda n° </th>
                                                                <th> Vendedor </th>
                                                                <th> Beneficiario </th>
                                                                <th> Certificado </th>
                                                                <th class="num"> Valor venda </th>
                                                                <th class="num"> Despesa </th>
                                                                <th class="num"> Alíq. bene. </th>
                                                                <th class="num"> Alíq. vend. </th>
                                                                <th class="num"> Parte beneficiario </th>
                                                                <th class="num"> Parte vendedor </th>
                                                                <th class="num"> Orteco </th>
                                                                <th> Data </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="tbl-lista-body" v-for="(list, listIndex) in pchk.listagem" :key="listIndex">
                                                                <td class="mono"> {{ list.venda }} </td>
                                                                <td> {{ list.vendedor }}</td>
                                                                <td> {{ list.beneficiario }}</td>
                                                                <td> {{ list.cartao }}</td>
                                                                <td class="num mono"> {{ list.valor }}</td>
                                                                <td class="num mono"> {{ list.despesa }}</td>
                                                                <td class="num mono"> {{ list.bene_pcent }}</td>
                                                                <td class="num mono"> {{ list.vend_pcent }}</td>
                                                                <td class="num mono"> {{ list.vlr_bene }}</td>
                                                                <td class="num mono"> {{ list.vlr_vend }}</td>
                                                                <td class="num mono"> {{ list.vlr_empresa }}</td>
                                                                <td class="mono"> {{ list.data }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                    </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="paybutton i2 grid3-1 soft-panel">
                        <dl class="totals">
                            <div><dt> Beneficiados pagos </dt><dd class="mono">{{ Payment.totalVendasPC[2] }}</dd></div>
                            <div><dt> Beneficiados não pagos </dt><dd class="mono">{{ Payment.totalVendasPC[3] }}</dd></div>
                        </dl>
                        <button type="button" @click="Payment.moveAllToPendingPay('BENE')"><AppIcon name="back" :size="15" /> Beneficiados não pagos </button>
                    </div>
                </section>
                <section class="beneholder grid2-1">
                    <div class="benecont scroll-brown grid3-0 soft-panel"> 
                        <div class="panel-title"><h2>Vendedores</h2></div>
                        <div v-if="loadingPC" class="loading-indicator">
                            <div class="spinner"></div>
                        </div>
                        <div v-else class="table-holder1"> 
                            <table class="paycheck-table">
                                <thead class="sortable">
                                    <tr class="tbl-head-head">
                                    <th @click="Payment.sortPcBy('borv')">Tipo</th>
                                    <th @click="Payment.sortPcBy('login')">Login</th>
                                    <th @click="Payment.sortPcBy('pago')">Pago</th>
                                    <th @click="Payment.sortPcBy('valor')" class="num">Valor</th>
                                    <th @click="Payment.sortPcBy('listagem')" class="num">Qnt listagem</th>
                                    <th> Listagem </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template v-for="(pchk) in paychecks.filter(filtrado => filtrado.borv == 'VEND')" :key="pchk.idpc">
                                    <!-- Linha Principal -->
                                    <tr class="tbl-head-body clickable" @dblclick="Payment.moveToPendingPay(pchk.idpc)">
                                        <td> Vendedor </td>
                                        <td>{{ pchk.login }}</td>
                                        <td><span :class="['tag', pchk.pago ? 'pchkpago is-on' : 'pchknaopago is-off']">{{ pchk.pago ? 'SIM' : 'NÃO' }}</span></td>
                                        <td class="num mono">{{ pchk.valor }}</td>
                                        <td class="num mono">{{ pchk.listagem.length }}</td>
                                        <td>
                                        <button type="button" class="btn-quiet" @click="Payment.toggleExpand(pchk.idpc)">
                                            {{ pchk.expand ? 'Colapsar' : 'Expandir' }}
                                        </button>
                                        </td>
                                    </tr>
                                    <!-- Linha Expandida -->
                                    <tr v-if="pchk.expand" class="expanded-row">
                                        <td colspan="6">
                                        <div class="bene-listagem-cont">
                                            <div class="bene-listagem scroll-brown">
                                                <div class="table-container">
                                                    <table>
                                                        <thead>
                                                            <tr class="tbl-lista-head">
                                                                <th> Venda n° </th>
                                                                <th> Vendedor </th>
                                                                <th> Beneficiario </th>
                                                                <th> Certificado </th>
                                                                <th class="num"> Valor venda </th>
                                                                <th class="num"> Despesa </th>
                                                                <th class="num"> Alíq. bene. </th>
                                                                <th class="num"> Alíq. vend. </th>
                                                                <th class="num"> Parte beneficiario </th>
                                                                <th class="num"> Parte vendedor </th>
                                                                <th class="num"> Orteco </th>
                                                                <th> Data </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr class="tbl-lista-body" v-for="(list, listIndex) in pchk.listagem" :key="listIndex">
                                                                <td class="mono"> {{ list.venda }} </td>
                                                                <td> {{ list.vendedor }}</td>
                                                                <td> {{ list.beneficiario }}</td>
                                                                <td> {{ list.cartao }}</td>
                                                                <td class="num mono"> {{ list.valor }}</td>
                                                                <td class="num mono"> {{ list.despesa }}</td>
                                                                <td class="num mono"> {{ list.bene_pcent }}</td>
                                                                <td class="num mono"> {{ list.vend_pcent }}</td>
                                                                <td class="num mono"> {{ list.vlr_bene }}</td>
                                                                <td class="num mono"> {{ list.vlr_vend }}</td>
                                                                <td class="num mono"> {{ list.vlr_empresa }}</td>
                                                                <td class="mono"> {{ list.data }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        </td>
                                    </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="paybutton i2 grid3-1 soft-panel">
                        <dl class="totals">
                            <div><dt> Vendedores pagos </dt><dd class="mono">{{ Payment.totalVendasPC[0] }}</dd></div>
                            <div><dt> Vendedores não pagos </dt><dd class="mono">{{ Payment.totalVendasPC[1] }}</dd></div>
                        </dl>
                        <button type="button" @click="Payment.moveAllToPendingPay('VEND')"><AppIcon name="back" :size="15" /> Vendedores não pagos </button>
                    </div>
                </section>
            </div>
            <div class="paybutton grid1-2 soft-panel">
                <dl class="totals">
                    <div><dt> Total pago </dt><dd class="mono">{{ (Number(Payment.totalVendasPC[0]) + Number(Payment.totalVendasPC[2])).toFixed(2) }}</dd></div>
                    <div><dt> Total não pago </dt><dd class="mono">{{ (Number(Payment.totalVendasPC[1]) + Number(Payment.totalVendasPC[3])).toFixed(2) }}</dd></div>
                </dl>
                <button type="button" @click="Payment.moveAllToPendingPay('ALL')"><AppIcon name="back" :size="15" /> Todos os não pagos </button>
            </div>
        </div>
    </div>
</template>

<script>
import Certificados from '../frontend/scripts/Janelas/certificados/Certificados';
import Payment from '../frontend/scripts/Janelas/payment/Payment';
import { prepareObjArrToCSV, generateCSV, numToStr } from '../frontend/scripts/utils';
import router from "@/router";
import AppIcon from "./AppIcon.vue";

export default {
    components: { AppIcon },
	data() {
		return {
            router,
            Certificados,

            Payment,
            payouts: Payment.payouts_,
            paychecks: Payment.paychecks_,
            pendingPays: Payment.pendingPays_,
            loadingPC: Payment.loadingPC_,
            loadingPO: Payment.loadingPO_,

            excelCol_pc: {
                borv: 'Tipo',
                idpc: 'ID',
                login: 'Pessoa',
                valor: 'Valor Total',
                qnt: 'Quantidade',
                pago: 'Pago'
            },
		};
	},
    methods: {
        objArrToCSV2(a,b){
            let newObjects = [];

            a.forEach(e => {
                newObjects.push({
                    borv: e.borv == 'BENE' ? "beneficiario" : "vendedor",
                    idpc: e.idpc,
                    login: e.login,
                    valor: numToStr(Number(e.valor)),
                    qnt: e.listagem.length,
                    pago: e.pago ? "sim" : "não"
                });
            });


            console.log(this.newObjects);
            const str_header = "inicio;fim\n" + Payment.datas.in + ";" + Payment.datas.fi + "\n\n";
            const str_body = prepareObjArrToCSV(newObjects,b);

            generateCSV(str_header + str_body, "pagamentos");
        },
    }
}
</script>

<style>
@import '../frontend/styles/paymentpage.css';
</style>