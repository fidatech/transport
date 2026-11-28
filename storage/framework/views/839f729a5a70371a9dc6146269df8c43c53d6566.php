<?php $__env->startSection('styles'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/plugin/light-gallery/css/lightgallery.css')); ?>">
<?php $__env->startSection('body'); ?>
<div class="body d-flex py-lg-3 py-md-2">
    <div class="container-xxl">
        <div class="row align-items-center">
            <div class="border-0 mb-4">
                <div
                    class="card-header py-3 no-bg bg-transparent d-flex align-items-center px-0 justify-content-between border-bottom flex-wrap">
                    <h3 class="h4 mb-0"><?php echo e(__('pages.dashboard')); ?></h3>
                </div>
            </div>
        </div> <!-- Row end  -->
        <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="row gx-3 row-cols-1 row-cols-sm-1 row-cols-md-1 row-cols-lg-2 row-cols-xl-3 row-cols-xxl-3" dir="ltr">
                <div class="col">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div id="apexsparka"></div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div id="apexsparkb"></div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div id="apexsparkc"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="row gx-3 row-cols-1 row-cols-sm-1 row-cols-md-1 row-cols-lg-2 row-cols-xl-3 row-cols-xxl-3" dir="ltr">
                <div class="col">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div id="apexsparkd"></div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div id="apexsparke"></div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card mb-3">
                        <div class="card-body">
                            <div id="apexsparkf"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row clearfix mb-3">
            <div class="col-xl-12 col-lg-12 col-md-12">
                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="m-0 fw-bold">Shipped Containers based on Months</h6>
                    </div>
                    <div class="card-body">
                        <div id="chart121"></div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center bg-transparent border-bottom-0">
                        <h6 class="m-0 fw-bold">Warehouses</h6>
                    </div>
                    <div class="card-body">
                        <div id="routes"></div>
                    </div>
                </div>
            </div>
        </div> <!-- Row end  -->
    </div>
</div>


<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script src="<?php echo e(asset('assets/bundles/apexcharts.bundle.js')); ?>"></script>

<!-- Jquery Page Js -->
<script src="<?php echo e(asset('assets/js/page/chart-apex.js')); ?>"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var warehouses = <?php echo json_encode($warehouses, 15, 512) ?>;
        var containerCounts = <?php echo json_encode($containerCountsW, 15, 512) ?>;

        var options = {
            chart: {
                height: 350,
                type: 'bar',
            },
            series: [{
                name: 'Container Count',
                data: containerCounts
            }],
            xaxis: {
                categories: warehouses
            },
            plotOptions: {
                bar: {
                    colors: {
                        ranges: [
                            {
                                from: 0,
                                to: 5,
                                color: '#FF0000'
                            },
                            {
                                from: 6,
                                to: 10,
                                color: '#00FF00'
                            },
                            {
                                from: 11,
                                to: 15,
                                color: '#0000FF'
                            },
                            {
                                from: 16,
                                to: 20,
                                color: '#FFFF00'
                            }
                        ]
                    }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#routes"), options);
        chart.render();
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        var months = <?php echo json_encode($months, 15, 512) ?>;
        var containerCounts = <?php echo json_encode($containerCounts, 15, 512) ?>;

        var options = {
            chart: {
                height: 350,
                type: 'bar', // Change the chart type to 'bar'
                toolbar: {
                    show: false,
                },
            },
            colors: ['#FF4560'], // Set the color of the bars
            series: [{
                name: 'Shipped Containers',
                data: containerCounts
            }],
            xaxis: {
                categories: months,
            },
        };

        var chart = new ApexCharts(document.querySelector("#chart121"), options);
        chart.render();
    });
// sparklines
$(document).ready(function() {
var randomizeArray = function (arg) {
    var array = arg.slice();
    var currentIndex = array.length,
    temporaryValue, randomIndex;

    while (0 !== currentIndex) {
        randomIndex = Math.floor(Math.random() * currentIndex);
        currentIndex -= 1;

        temporaryValue = array[currentIndex];
        array[currentIndex] = array[randomIndex];
        array[randomIndex] = temporaryValue;
    }
    return array;
}

// data for the sparklines that appear below header area
var sparklineData = [47, 45, 54, 38, 56, 24, 65, 31, 37, 39, 62, 51, 35, 41, 35, 27, 93, 53, 61, 27, 54, 43, 19, 46];

// topb big chart
var lang = '<?php echo e(app()->getLocale()); ?>';
var rtlOption = (lang === 'pa' || lang === 'da') ? true : false;

var spark1 = {
    chart: {
        type: 'area',
        height: 160,
        sparkline: {
            enabled: true
        },
        rtl: rtlOption
    },
    stroke: {
        width: 2
    },
    series: [{
        data: randomizeArray(sparklineData)
    }],
    colors: ['#ff4560'],
    title: {
        text: '<?php echo e($total_agents); ?>',
        offsetX: 0,
        style: {
            fontSize: '24px',
            cssClass: 'apexcharts-yaxis-title',
            textAlign: 'center',
        }
    },
    subtitle: {
        text: 'Total Agents',
        offsetX: 0,
        style: {
            fontSize: '14px',
            cssClass: 'apexcharts-yaxis-title',
            textAlign: 'center',
        }
    }
}

var spark1 = new ApexCharts(document.querySelector("#apexsparka"), spark1);
spark1.render();

var spark2 = {
    chart: {
        type: 'area',
        height: 160,
        sparkline: {
            enabled: true
        },
        rtl: rtlOption
    },
    stroke: {
        width: 2
    },
    series: [{
        data: randomizeArray(sparklineData)
    }],
    colors: ['#ff4560'],
    title: {
        text: '<?php echo e($total_customers); ?>',
        offsetX: 0,
        style: {
            fontSize: '24px',
            cssClass: 'apexcharts-yaxis-title'
        }
    },
    subtitle: {
        text: 'Customers',
        offsetX: 0,
        style: {
            fontSize: '14px',
            cssClass: 'apexcharts-yaxis-title'
        }
    }
}

var spark2 = new ApexCharts(document.querySelector("#apexsparkb"), spark2);
spark2.render();

var spark3 = {
    chart: {
        type: 'area',
        height: 160,
        sparkline: {
            enabled: true
        },
        rtl: rtlOption
    },
    stroke: {
        width: 2
    },
    colors: ['#f7c56b'],
    series: [{
        data: randomizeArray(sparklineData)
    }],
    xaxis: {
        crosshairs: {
            width: 1
        },
    },
    title: {
        text: '$ <?php echo e(round($expenses)); ?>',
        offsetX: 0,
        style: {
            fontSize: '24px',
            cssClass: 'apexcharts-yaxis-title'
        }
    },
    subtitle: {
        text: 'Office Expenses',
        offsetX: 0,
        style: {
            fontSize: '14px',
            cssClass: 'apexcharts-yaxis-title'
        }
    }
}

var spark3 = new ApexCharts(document.querySelector("#apexsparkc"), spark3);
spark3.render();

var spark5 = {
    chart: {
        type: 'area',
        height: 160,
        sparkline: {
            enabled: true
        },
        rtl: rtlOption
    },
    stroke: {
        width: 2
    },
    series: [{
        data: randomizeArray(sparklineData)
    }],
    colors: ['#0071ff'],
    title: {
        text: '<?php echo e($containers); ?>',
        offsetX: 0,
        style: {
            fontSize: '24px',
            cssClass: 'apexcharts-yaxis-title'
        }
    },
    subtitle: {
        text: 'Total Containers',
        offsetX: 0,
        style: {
            fontSize: '14px',
            cssClass: 'apexcharts-yaxis-title'
        }
    }
}

var spark5 = new ApexCharts(document.querySelector("#apexsparkd"), spark5);
spark5.render();

var spark6 = {
    chart: {
        type: 'area',
        height: 160,
        sparkline: {
            enabled: true
        },
        rtl: rtlOption
    },
    stroke: {
        width: 2
    },
    series: [{
        data: randomizeArray(sparklineData)
    }],
    colors: ['#17ff18'],
    title: {
        text: '<?php echo e($sealed_containers); ?>',
        offsetX: 0,
        style: {
            fontSize: '24px',
            cssClass: 'apexcharts-yaxis-title'
        }
    },
    subtitle: {
        text: 'Sealed Containers',
        offsetX: 0,
        style: {
            fontSize: '14px',
            cssClass: 'apexcharts-yaxis-title'
        }
    }
}

var spark6 = new ApexCharts(document.querySelector("#apexsparke"), spark6);
spark6.render();

var spark7 = {
    chart: {
        type: 'area',
        height: 160,
        sparkline: {
            enabled: true
        },
        rtl: rtlOption
    },
    stroke: {
        width: 2
    },
    colors: ['#f707b2'],
    series: [{
        data: randomizeArray(sparklineData)
    }],
    xaxis: {
        crosshairs: {
            width: 1
        },
    },
    title: {
        text: '<?php echo e($loading_containers); ?>',
        offsetX: 0,
        style: {
            fontSize: '24px',
            cssClass: 'apexcharts-yaxis-title'
        }
    },
    subtitle: {
        text: 'Loading Containers',
        offsetX: 0,
        style: {
            fontSize: '14px',
            cssClass: 'apexcharts-yaxis-title'
        }
    }
}

var spark7 = new ApexCharts(document.querySelector("#apexsparkf"), spark7);
spark7.render();
var options1 = {
    chart: {
        type: 'line',
        width: 100,
        height: 35,
        sparkline: {
            enabled: true
        }
    },
    stroke: {
        width: 2
    },
    colors:['#f7c56b'],
    series: [{
      data: [25, 66, 41, 89, 63, 25, 44, 12, 36, 9, 54]
    }],

    tooltip: {
        fixed: {
            enabled: false
        },
        x: {
            show: false
        },
        y: {
            title: {
                formatter: function (seriesName) {
                    return ''
                }
            }
        },
        marker: {
            show: false,
        }
    }
}
new ApexCharts(document.querySelector("#apexspark-chart1"), options1).render();

var options2 = {
    chart: {
        type: 'line',
        width: 100,
        height: 35,
        sparkline: {
            enabled: true
        }
    },
    stroke: {
        width: 2
    },
    colors:['#f7c56b'],
    series: [{
      data: [12, 14, 2, 47, 42, 15, 47, 75, 65, 19, 14]
    }],
    tooltip: {
        fixed: {
            enabled: false
        },
        x: {
            show: false
        },
        y: {
            title: {
                formatter: function (seriesName) {
                    return ''
                }
            }
        },
        marker: {
            show: false
        }
    }
}

new ApexCharts(document.querySelector("#apexspark-chart2"), options2).render();

var options3 = {
    chart: {
        type: 'bar',
        width: 100,
        height: 35,
        sparkline: {
            enabled: true
        }
    },
    stroke: {
        width: 2
    },
    plotOptions: {
        bar: {
            columnWidth: '80%'
        }
    },
    colors:['#f7c56b'],
    series: [{
        data: [47, 45, 74, 14, 56, 74, 14, 11, 7, 39, 82]
    }],
    labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
    xaxis: {
        crosshairs: {
            width: 1
        },
    },
    tooltip: {
        fixed: {
            enabled: false
        },
        x: {
            show: false
        },
        y: {
            title: {
                formatter: function (seriesName) {
                    return ''
                }
            }
        },
        marker: {
            show: false
        }
    }
}
new ApexCharts(document.querySelector("#apexspark-chart3"), options3).render();

var options4 = {
    chart: {
        type: 'bar',
        width: 100,
        height: 35,
        sparkline: {
            enabled: true
        }
    },
    stroke: {
        width: 2
    },
    plotOptions: {
        bar: {
            columnWidth: '80%'
        }
    },
    colors:['#f7c56b'],
    series: [{
        data: [25, 66, 41, 89, 63, 25, 44, 12, 36, 9, 54]
    }],
    labels: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11],
    xaxis: {
        crosshairs: {
            width: 1
        },
    },
    tooltip: {
        fixed: {
            enabled: false
        },
        x: {
            show: false
        },
        y: {
            title: {
                formatter: function (seriesName) {
                    return ''
                }
            }
        },
        marker: {
            show: false
        }
    }
}
new ApexCharts(document.querySelector("#apexspark-chart4"), options4).render();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.base', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/mastaan/Code/LARAVEL PROJECTS/ERGPOWER/resources/views/index.blade.php ENDPATH**/ ?>