var chart = [];
const generateTable = (data, type) => {
  let html = ''; let row;

  const months = ['jan', 'feb', 'mar', 'apr', 'may', 'jun', 'jul', 'ags', 'sep', 'oct', 'nov', 'des'];
  
  if(type == 'lama_baru') {
      let total_all_total = 0;
      let total_all = {};
      
      for (let i in data.data) {
          let row = data.data[i];
      
          let total_all_row = months.reduce((acc, month) => acc + parseInt(row[`${month}_total`]) || 0, 0);

          months.forEach(month => {
              total_all[`${month}_lama`] = (total_all[`${month}_lama`] || 0) + (parseInt(row[`${month}_lama`]) || 0);
              total_all[`${month}_baru`] = (total_all[`${month}_baru`] || 0) + (parseInt(row[`${month}_baru`]) || 0);
              total_all[`${month}_total`] = (total_all[`${month}_total`] || 0) + (parseInt(row[`${month}_total`]) || 0);
          });
      
          total_all_total += total_all_row;
      
          html += `<tr>`;
          for (let j in row) {
              html += `<td align="${j=='tahun' ? 'center' : 'right'}">${row[j]}</td>`;
          }
          html += `<td align="right" valign="middle">${total_all_row}</td>
                  </tr>`;
      }
      
      html += `<tr>
                  <td><b>TOTAL</b></td>
                  ${months.map(month => `
                  <td align="right">${total_all[`${month}_baru`] || 0}</td>
                  <td align="right">${total_all[`${month}_lama`] || 0}</td>
                  <td align="right">${total_all[`${month}_total`] || 0}</td>
                  `).join('')}
                  <td align="right">${total_all_total}</td>
                  </tr>`;
                  
      $(`#table_order_rad_${type} tbody`).html(html);

      // per year
      row = data.data.pop();
      total_all = months.reduce((acc, month) => acc + parseInt(row[`${month}_total`] || 0), 0);
      html = `<tr>
                <td><b>TOTAL</b></td>
                ${months.map(month => `
                <td align="center">${row[`${month}_baru`]}</td>
                <td align="center">${row[`${month}_lama`]}</td>
                <td align="center">${row[`${month}_total`]}</td>
                `).join('')}
                <td align="center">${total_all}</td>
              </tr>`;
      $(`#table_order_rad_${type}_per_year tbody`).html(html);

  } else if(type == 'order') {
      let total_all_total = 0;
      let total_all = {};
      
      for (let i in data.data) {
          let row = data.data[i];
      
          let total_all_row = months.reduce((acc, month) => acc + parseInt(row[`${month}_total`]) || 0, 0);

          months.forEach(month => {
              total_all[`${month}_usg`] = (total_all[`${month}_usg`] || 0) + (parseInt(row[`${month}_usg`]) || 0);
              total_all[`${month}_usg_kebidanan`] = (total_all[`${month}_usg_kebidanan`] || 0) + (parseInt(row[`${month}_usg_kebidanan`]) || 0);
              total_all[`${month}_ct_scan`] = (total_all[`${month}_ct_scan`] || 0) + (parseInt(row[`${month}_ct_scan`]) || 0);
              total_all[`${month}_rontgen`] = (total_all[`${month}_rontgen`] || 0) + (parseInt(row[`${month}_rontgen`]) || 0);
              total_all[`${month}_total`] = (total_all[`${month}_total`] || 0) + (parseInt(row[`${month}_total`]) || 0);
          });
      
          total_all_total += total_all_row;
      
          html += `<tr>`;
          for (let j in row) {
              html += `<td align="${j=='tahun' ? 'center' : 'right'}">${row[j]}</td>`;
          }
          html += `<td align="right" valign="middle">${total_all_row}</td>
                  </tr>`;
      }
      
      html += `<tr>
                  <td><b>TOTAL</b></td>
                  ${months.map(month => `
                  <td align="right">${total_all[`${month}_usg`] || 0}</td>
                  <td align="right">${total_all[`${month}_usg_kebidanan`] || 0}</td>
                  <td align="right">${total_all[`${month}_ct_scan`] || 0}</td>
                  <td align="right">${total_all[`${month}_rontgen`] || 0}</td>
                  <td align="right">${total_all[`${month}_total`] || 0}</td>
                  `).join('')}
                  <td align="right">${total_all_total}</td>
                  </tr>`;
                  
      $(`#table_order_rad_${type} tbody`).html(html);

      // per year
      row = data.data.pop();
      total_all = months.reduce((acc, month) => acc + parseInt(row[`${month}_total`] || 0), 0);
      html = `<tr>
                <td><b>TOTAL</b></td>
                ${months.map(month => `
                <td align="center">${row[`${month}_usg`]}</td>
                <td align="center">${row[`${month}_usg_kebidanan`]}</td>
                <td align="center">${row[`${month}_ct_scan`]}</td>
                <td align="center">${row[`${month}_rontgen`]}</td>
                <td align="center">${row[`${month}_total`]}</td>
                `).join('')}
                <td align="center">${total_all}</td>
              </tr>`;
      $(`#table_order_rad_${type}_per_year tbody`).html(html);

  } else if(type == 'total_kunj' || type == 'total_order') {

      let total_all_total = 0, total_all = {};
      
      for (let i in data.data) {
          row = data.data[i];
          
          let total_all_row = months.reduce((acc, month) => acc + (parseInt(row[month]) || 0), 0);
          
          months.forEach(month => {
              total_all[`${month}_total`] = (total_all[`${month}_total`] || 0) + (parseInt(row[`${month}`]) || 0);
          })

          total_all_total += total_all_row;

          html += `<tr>`;
          for (let j in row) {
              html += `<td align="${j=='tahun' ? 'center' : 'right'}">${row[j]}</td>`;
          }
          html += `</tr>`;
      }

      html += `<tr>
                <td align="center"><b>TOTAL</b></td>
                ${months.map(month => `
                    <td align="right">${total_all[`${month}_total`]}</td>
                `).join('')}
                <td align="right">${total_all_total}</td>
              </tr>`;
      $(`#table_order_rad_${type} tbody`).html(html);
  
      // per year
      row = data.data.pop();
      html = `<tr><td align="center"><b>TOTAL</b></td>${Object.values(row).map(value => `<td align="right">${value}</td>`).slice(1, row.length).join('')}</tr>`;
      $(`#table_order_rad_${type}_per_year tbody`).html(html);
      console.log(`table_order_rad_${type}_per_year`)
  
  }
}

const initiateApexChart = (elementId, series, categories) => {
    var element = document.getElementById(elementId);

    var height = parseInt(KTUtil.css(element, 'height'));
    var labelColor = KTUtil.getCssVariableValue('--kt-gray-500');
    var borderColor = KTUtil.getCssVariableValue('--kt-gray-200');

    if (!element) {
        return;
    }

    var options = {
        series: series,
        chart: {
            fontFamily: 'inherit',
            type: 'bar',
            height: height,
            toolbar: {
                show: false
            }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '70%',
                endingShape: 'rounded'
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 2,
            colors: ['transparent']
        },
        xaxis: {
            categories: categories,
            axisBorder: {
                show: false,
            },
            axisTicks: {
                show: false
            },
            labels: {
                style: {
                    colors: labelColor,
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                style: {
                    colors: labelColor,
                    fontSize: '12px'
                }
            }
        },
        fill: {
            opacity: 1
        },
        states: {
            normal: {
                filter: {
                    type: 'none',
                    value: 0
                }
            },
            hover: {
                filter: {
                    type: 'none',
                    value: 0
                }
            },
            active: {
                allowMultipleDataPointsSelection: false,
                filter: {
                    type: 'none',
                    value: 0
                }
            }
        },
        tooltip: {
            style: {
                fontSize: '12px'
            }
        },
        grid: {
            borderColor: borderColor,
            strokeDashArray: 4,
            yaxis: {
                lines: {
                    show: true
                }
            }
        }
    };

    if (chart[elementId]) chart[elementId].destroy();
    chart[elementId] = new ApexCharts(element, options);
    chart[elementId].render();

}