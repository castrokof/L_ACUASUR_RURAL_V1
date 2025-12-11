<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Factura de Servicios</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 9px;
      margin: 15px;
      color: #000;
    }
    .container {
      max-width: 960px;
      margin: auto;
      padding: 8px;
      border: 1px solid #000;
    }
    .header-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 8px;
    }
    .header-table td {
      vertical-align: top;
      padding: 4px;
    }
    .section {
      margin-bottom: 8px;
    }
    .section-title {
      font-weight: bold;
      background-color: #ddd;
      padding: 4px;
      border: 1px solid #000;
      text-transform: uppercase;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 4px;
    }
    td, th {
      border: 1px solid #000;
      padding: 3px;
      vertical-align: top;
      font-size: 9px;
    }
    .text-right {
      text-align: right;
    }
    .text-center {
      text-align: center;
    }
    .bold {
      font-weight: bold;
    }
    
        .flex-table {
      display: flex;
      justify-content: space-between;
      gap: 10px;
      margin-top: 4px;
    }
    
    .flex-table > .col-table {
      width: 49%;
    }
  </style>
</head>
<body>
  <div class="container">
    <table class="header-table">
      <tr>
        <td style="width: 40%; text-align: center;">
          <strong>ACUAPROGRAMMER SAS</strong><br>
          NIT 1130629762-8<br>
          Documento Equivalente Servicios Públicos Domiciliarios<br>
          No. ASPD77772970
        </td>
        <td style="width: 60%;">
          <div class="section-title">Datos del Suscriptor</div>
          <table>
            <tr><td><strong>Nombre:</strong> Sandra Lorena Jimanez Muñoz</td><td><strong>Ubicación:</strong> Bosque Encantado Sur</td></tr>
            <tr><td><strong>Medidor:</strong> H22VA006136</td><td><strong>Diámetro:</strong> 1/2"</td></tr>
            <tr><td><strong>Clase de servicio:</strong> Residencial</td><td><strong>Estrato:</strong> 3 - MEDIO BAJO</td></tr>
            <tr><td><strong>Ciclo:</strong> CS 232</td><td><strong>Tarifa:</strong> VIGENCIA -2025-7-53-JAMUNDI</td></tr>
          </table>
        </td>
      </tr>
    </table>
    <div class="section">
      <div class="section-title">Detalle del Consumo</div>
        
     <table class="header-table">
         <tr>
        <td style="width: 50%;">     
        <table>
          <tr class="bold text-center"><td colspan="7">ACUEDUCTO</td></tr>
          <tr class="bold text-center">
            <td>Concepto</td><td>M3</td><td>Referencia</td><td>Tarifa</td><td>Costo Real</td><td>Subsidio</td><td>Neto</td>
          </tr>
          <tr><td>Cargo fijo</td><td>-</td><td>8.200,31</td><td>8.200,31</td><td>0,00</td><td>0,00</td><td>8.200,00</td></tr>
          <tr><td>Consumo básico</td><td>16</td><td>2.233,83</td><td>2.010,39</td><td>35.741,00</td><td>-3.575,00</td><td>32.166,00</td></tr>
          <tr><td>Consumo comp.</td><td>6</td><td>2.233,83</td><td>2.233,83</td><td>13.403,00</td><td>0,00</td><td>13.403,00</td></tr>
          <tr><td>Consumo sunt.</td><td>0</td><td>2.233,83</td><td>2.233,83</td><td>0,00</td><td>0,00</td><td>0,00</td></tr>
          <tr class="bold"><td class="text-right">Total</td><td>22</td><td></td><td></td><td>57.344,00</td><td>-3.575,00</td><td>53.769,00</td></tr>
        </table>
        </td>
      
    
      <td style="width: 50%;">  
        <table>
          <tr class="bold text-center"><td colspan="7">ALCANTARILLADO</td></tr>
          <tr class="bold text-center">
            <td>Concepto</td><td>M3</td><td>Referencia</td><td>Tarifa</td><td>Costo Real</td><td>Subsidio</td><td>Neto</td>
          </tr>
          <tr><td>Cargo fijo</td><td>-</td><td>4.846,00</td><td>4.846,00</td><td>4.846,00</td><td>0,00</td><td>4.846,00</td></tr>
          <tr><td>Consumo básico</td><td>16</td><td>1.405,51</td><td>1.264,00</td><td>22.488,00</td><td>-2.249,00</td><td>20.239,00</td></tr>
          <tr><td>Consumo comp.</td><td>6</td><td>1.405,51</td><td>1.405,00</td><td>8.433,00</td><td>0,00</td><td>8.433,00</td></tr>
          <tr><td>Consumo sunt.</td><td>0</td><td>1.405,51</td><td>1.405,00</td><td>0,00</td><td>0,00</td><td>0,00</td></tr>
          <tr class="bold"><td class="text-right">Total</td><td>22</td><td></td><td>0,00</td><td>35.767,00</td><td>-2.249,00</td><td>33.518,00</td></tr>
        </table>
        </td>
        </tr>
    </table>
    </div>
    <div class="section">
        <table class="header-table">
        <tr>
        <td style="width: 40%;"> 
        
      <div class="section-title">Creditos Otorgados y financiación</div>
            <table>
              <tr class="bold text-center">
                <td rowspan="2">Descripción</td>
                <td rowspan="2">Valor de la cuota</td>
                <td rowspan="2">Saldo</td>
                <td colspan="3">Cuotas</td>
              </tr>
              <tr class="bold text-center">
                <td>Tot</td>
                <td>Fac</td>
                <td>Pend</td>
              </tr>
              <tr>
                <td>--</td><td>--</td><td></td><td></td><td></td><td></td>
              </tr>
              <tr>
                <td>--</td><td>--</td><td></td><td></td><td></td><td></td>
              </tr>
              <tr>
                <td>--</td><td>--</td><td></td><td></td><td></td><td></td>
              </tr>
              <tr>
                <td>--</td><td>--</td><td></td><td></td><td></td><td></td>
              </tr>
               <tr>
                <td>--</td><td>--</td><td></td><td></td><td></td><td></td>
              </tr>
               <tr>
                <td>--</td><td>--</td><td></td><td></td><td></td><td></td>
              </tr>
               <tr>
                <td>--</td><td>--</td><td></td><td></td><td></td><td></td>
              </tr>
              <tr class="bold">
                <td colspan="3" class="text-right">Total créditos</td>
                <td colspan="3">0</td>
              </tr>
            </table>
      </td>
        <td style="width: 60%;"> 
        
      <div class="section-title">Resumen del Cobro</div>
      <table>
        <tr><td>Saldo anterior acueducto</td><td class="text-right">$60.690</td></tr>
        <tr><td>Cargo fijo acueducto</td><td class="text-right">$8.200</td></tr>
        <tr><td>Consumo acueducto</td><td class="text-right">$49.144</td></tr>
        <tr><td>Subsidio acueducto</td><td class="text-right">-$3.575</td></tr>
        <tr><td>Saldo anterior alcantarillado</td><td class="text-right">$37.870</td></tr>
        <tr><td>Ajuste decena alcantarillado</td><td class="text-right">$4</td></tr>
        <tr><td>Cargo fijo alcantarillado</td><td class="text-right">$4.846</td></tr>
        <tr><td>Vertimiento alcantarillado</td><td class="text-right">$30.921</td></tr>
        <tr><td>Subsidio vertimiento alcantarillado</td><td class="text-right">-$2.249</td></tr>
        <tr><td>Ajuste decena</td><td class="text-right">-$3</td></tr>
        <tr><td>Recargo mora acueducto</td><td class="text-right">$254</td></tr>
        <tr><td>Recargo mora alcantarillado</td><td class="text-right">$158</td></tr>
        <tr class="bold"><td>TOTAL A PAGAR</td><td class="text-right">$186.260</td></tr>
      </table>
      </td>
 
      </tr>
      </table>
    </div>



    <div class="section">
        <table class="header-table">
        <tr>
       <td style="width: 40%;">     
      <div class="section-title">Último Pago</div>
      <table>
        <tr>
          <td><strong>Fecha:</strong></td>
          <td><strong>Valor:</strong></td>
          <td><strong>Medio:</strong></td>
        </tr>
        <tr>
          <td>24 JUN 2025</td>
          <td>$98.510</td>
          <td>BANCOLOMBIA - EFECTIVO</td>
        </tr>
        <tr><td colspan="3"><strong>Estado del servicio:</strong> CON SERVICIO</td></tr>
      </table>
      </td>
       <td style="width: 60%;">     
      <div class="section-title"></div>
      <table>
        <tr>
          <td><strong>Pague Hasta:</strong> 23 JUL 2025</td>
          <td><strong>Fecha Suspensión:</strong> 24 JUL 2025</td>
          <td><strong>Medio:</strong> BANCOLOMBIA - EFECTIVO</td>
        </tr>
        <tr><td colspan="3"><strong>Estado del servicio:</strong> CON SERVICIO</td></tr>
      </table>
      </td>
      </tr>
    </div>
  </div>
</body>
</html>
