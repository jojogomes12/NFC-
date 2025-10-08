<?php
require __DIR__ . '/vendor/autoload.php';

use NFePHP\NFe\Make;
use NFePHP\DA\NFe\Danfe;

// -------------------------
// 1. Criar NF-e
// -------------------------
$nfe = new Make();

// -------------------------
// 2. Identificação da nota
// -------------------------
$std = new stdClass();
$std->versao = '4.00';
$std->Id = null;
$std->pk_nItem = null;
$nfe->taginfNFe($std);

$std = new stdClass();
$std->cUF = 35;
$std->cNF = rand(10000000, 99999999);
$std->natOp = 'VENDA';
$std->mod = 55;
$std->serie = 1;
$std->nNF = 1;
$std->dhEmi = date('Y-m-d\TH:i:sP');
$std->dhSaiEnt = null;
$std->tpNF = 1;
$std->idDest = 1;
$std->cMunFG = 3550308;
$std->tpImp = 1;
$std->tpEmis = 1;
$std->cDV = 0;
$std->tpAmb = 2;
$std->finNFe = 1;
$std->indFinal = 1;
$std->indPres = 1;
$std->procEmi = 0;
$std->verProc = '1.0.0';
$nfe->tagide($std);

// -------------------------
// 3. Emitente
// -------------------------
$std = new stdClass();
$std->xNome = 'ORLA  SCOOTER  LTDA';
$std->xFant = 'LOJA TESTE';
$std->IE = '123456789';
$std->IEST = null;
$std->IM = null;
$std->CNAE = null;
$std->CRT = 3;
$std->CNPJ = '12345678000199';
$nfe->tagemit($std);

$std = new stdClass();
$std->xLgr = 'Rua de teste';
$std->nro = '100';
$std->xCpl = null;
$std->xBairro = 'Centro';
$std->cMun = 3550308;
$std->xMun = 'RIO DE JANEIRO';
$std->UF = 'RJ';
$std->CEP = '01000000';
$std->cPais = 1058;
$std->xPais = 'Brasil';
$std->fone = null;
$nfe->tagenderEmit($std);

// -------------------------
// 4. Destinatário
// -------------------------
$std = new stdClass();
$std->xNome = 'CLIENTE TESTE';
$std->indIEDest = 9;
$std->IE = null;
$std->ISUF = null;
$std->IM = null;
$std->email = null;
$std->CPF = '12345678909';
$nfe->tagdest($std);

$std = new stdClass();
$std->xLgr = 'Rua do Cliente';
$std->nro = '200';
$std->xCpl = null;
$std->xBairro = 'Bairro Teste';
$std->cMun = 3550308;
$std->xMun = 'Sao Paulo';
$std->UF = 'SP';
$std->CEP = '01000001';
$std->cPais = 1058;
$std->xPais = 'Brasil';
$std->fone = null;
$nfe->tagenderDest($std);

// -------------------------
// 5. Produtos
// -------------------------
$produtos = [
    ['cProd'=>'001','xProd'=>'Produto A','NCM'=>'12345678','CFOP'=>'5102','uCom'=>'UN','qCom'=>2,'vUnCom'=>50.00],
    ['cProd'=>'002','xProd'=>'Produto B','NCM'=>'87654321','CFOP'=>'5102','uCom'=>'UN','qCom'=>1,'vUnCom'=>30.00]
];

$itemNum = 0;
foreach($produtos as $p){
    $itemNum++;
    
    $std = new stdClass();
    $std->item = $itemNum;
    $std->cProd = $p['cProd'];
    $std->cEAN = 'SEM GTIN';
    $std->xProd = $p['xProd'];
    $std->NCM = $p['NCM'];
    $std->CFOP = $p['CFOP'];
    $std->uCom = $p['uCom'];
    $std->qCom = $p['qCom'];
    $std->vUnCom = $p['vUnCom'];
    $std->vProd = $p['qCom'] * $p['vUnCom'];
    $std->cEANTrib = 'SEM GTIN';
    $std->uTrib = $p['uCom'];
    $std->qTrib = $p['qCom'];
    $std->vUnTrib = $p['vUnCom'];
    $std->indTot = 1;
    $nfe->tagprod($std);

    $std = new stdClass();
    $std->item = $itemNum;
    $std->vTotTrib = 0.00;
    $nfe->tagimposto($std);
    
    $std = new stdClass();
    $std->item = $itemNum;
    $std->orig = 0;
    $std->CST = '00';
    $std->modBC = 3;
    $std->vBC = $p['qCom'] * $p['vUnCom'];
    $std->pICMS = 18.00;
    $std->vICMS = ($p['qCom'] * $p['vUnCom']) * 0.18;
    $nfe->tagICMS($std);
    
    $std = new stdClass();
    $std->item = $itemNum;
    $std->CST = '07';
    $nfe->tagPIS($std);
    
    $std = new stdClass();
    $std->item = $itemNum;
    $std->CST = '07';
    $nfe->tagCOFINS($std);
}

// -------------------------
// 6. Totais
// -------------------------
$vProd = array_sum(array_map(fn($p) => $p['qCom']*$p['vUnCom'], $produtos));
$vICMS = $vProd * 0.18;

$std = new stdClass();
$std->vBC = $vProd;
$std->vICMS = $vICMS;
$std->vICMSDeson = 0.00;
$std->vFCP = 0.00;
$std->vBCST = 0.00;
$std->vST = 0.00;
$std->vFCPST = 0.00;
$std->vFCPSTRet = 0.00;
$std->vProd = $vProd;
$std->vFrete = 0.00;
$std->vSeg = 0.00;
$std->vDesc = 0.00;
$std->vII = 0.00;
$std->vIPI = 0.00;
$std->vIPIDevol = 0.00;
$std->vPIS = 0.00;
$std->vCOFINS = 0.00;
$std->vOutro = 0.00;
$std->vNF = $vProd;
$std->vTotTrib = 0.00;
$nfe->tagICMSTot($std);

// -------------------------
// 7. Transporte
// -------------------------
$std = new stdClass();
$std->modFrete = 9;
$nfe->tagtransp($std);

// -------------------------
// 8. Pagamento
// -------------------------
$std = new stdClass();
$nfe->tagpag($std);

$std = new stdClass();
$std->indPag = 0;
$std->tPag = '01';
$std->vPag = $vProd;
$nfe->tagdetPag($std);

// -------------------------
// 9. Informações Adicionais
// -------------------------
$std = new stdClass();
$std->infCpl = 'Nota Fiscal de Teste - Ambiente de Homologacao';
$nfe->taginfAdic($std);

// -------------------------
// 10. Responsável Técnico
// -------------------------
$std = new stdClass();
$std->CNPJ = '12345678000199';
$std->xContato = 'Desenvolvedor Teste';
$std->email = 'dev@teste.com';
$std->fone = '11999999999';
$nfe->taginfRespTec($std);

// -------------------------
// 11. Montar NF-e
// -------------------------
try {
    $nfe->montaNFe();
    $xml = $nfe->getXML();
    
    // Salvar XML
    if (!is_dir('storage/nfe/xml')) {
        mkdir('storage/nfe/xml', 0777, true);
    }
    file_put_contents('storage/nfe/xml/nfe_teste.xml', $xml);
    
    // -------------------------
    // 12. Gerar DANFE PDF
    // -------------------------
    if (!is_dir('storage/nfe/danfe')) {
        mkdir('storage/nfe/danfe', 0777, true);
    }
    
    $danfe = new Danfe($xml);
    $danfe->montaDANFE();
    $pdf = $danfe->render();
    
    file_put_contents('storage/nfe/danfe/nfe_teste.pdf', $pdf);
    
    echo "✅ Simulação completa gerada:\n";
    echo "- XML: storage/nfe/xml/nfe_teste.xml\n";
    echo "- DANFE PDF: storage/nfe/danfe/nfe_teste.pdf\n";
    
} catch (\Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
}