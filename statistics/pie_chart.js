
function create_plots(plot_data) {
  create_downloads_plot(plot_data)
  create_source_plot(plot_data)
};

function create_downloads_plot(plot_data) {
  downloaded = 0
  from_memory = 0
  failed = 0

  plot_data.forEach(element => {
    downloaded += parseInt(element["downloaded"])
    from_memory += parseInt(element["from_memory"])
    failed += parseInt(element["failed"])
  });

  total = parseInt(downloaded) + parseInt(from_memory)

  const data = [{
    values: [downloaded, from_memory, failed],
    labels: ['Downloaded', 'From Memory', 'Failed'],
    type: 'pie',
    textinfo: 'label+percent+value',
    hoverinfo: "none",
  }];

  const layout = {
    title: {
      text: "Tile downloader",
      x: 0.5
    },
    height: 850,
    width: 650,
    annotations: [{
      font: {
        size: 20,
        color: "white"
      },
      showarrow: false,
      text: format_number(total)}],
      legend: {
        x: -0.1, 
        y: 1,  
        orientation: 'v' 
      }
  };

  Plotly.newPlot('pie_chart_downloads', data, layout);
}

function create_source_plot(plot_data) {
  values = []
  labels = []

  plot_data.forEach(element => {
    values.push(element["downloaded"])
    labels.push(element["source"])
  });

  const data = [{
    values: values,
    labels: labels,
    type: 'pie',
    textinfo: 'label+percent+value',
    hoverinfo: "none",
  }];

  const layout = {
    title: {
      text: 'Tile source',
      x: 0.4
    },
    height: 850,
    width: 800,
  };

  Plotly.newPlot('pie_chart_source', data, layout);
}

function format_number(number) {
  return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".")
}
