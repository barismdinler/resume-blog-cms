<section>
    <script src="<?php echo $adminUrl ?>/charts/apexcharts.js"></script>

    <?php
    $admin = $db->prepare('SELECT * FROM website_admin WHERE ad_id=?');
    $admin->execute(array(1));
    $adminGet = $admin->fetch(PDO::FETCH_ASSOC);
    ?>
    <div class="dashboard-container">
        <!-- Daily Statistics -->
        <div class="ap-statistics">
            <div class="card-body">
                <div class="card-nav">
                    <div class="chard-name">Daily Changes</div>
                </div>
                <div class="chart-box">
                    <div id="chart1"></div>
                </div>
            </div>
        </div>

        <?php
        $monthlyAnalysis = $db->prepare('SELECT 
        SUM(read_count) as total_read,
        SUM(visitor_count) as total_visitor,
        SUM(comment_count) as total_comment
        FROM daily_analytics');
        $monthlyAnalysis->execute();
        $monthlyGet = $monthlyAnalysis->fetch(PDO::FETCH_ASSOC);
        ?>

        <!-- Widget List -->
        <div class="row-flex-card widgets">

            <div class="item">
                <div class="card-body">
                    <div class="desc">
                        <div class="detail">
                            <div class="name">Total Visit</div>
                            <div class="count"><?php echo number_shorten($monthlyGet['total_visitor']) ?></div>
                        </div>
                        <div class="icon">

                        </div>
                    </div>
                    <div id="chart3" class="chart-widget-box"></div>
                </div>
            </div>

            <div class="item">
                <div class="card-body">
                    <div class="desc">
                        <div class="detail">
                            <div class="name">Total Read</div>
                            <div class="count"><?php echo number_shorten($monthlyGet['total_read']) ?></div>
                        </div>
                        <div class="icon">

                        </div>
                    </div>
                    <div id="chart4" class="chart-widget-box"></div>
                </div>
            </div>

            <div class="item">
                <div class="card-body">
                    <div class="desc">
                        <div class="detail">
                            <div class="name">Total Comment</div>
                            <div class="count"><?php echo number_shorten($monthlyGet['total_comment']) ?></div>
                        </div>
                        <div class="icon">

                        </div>
                    </div>
                    <div class="chart-2 chart-widget-box" id="chart5"></div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
    $('.selected-page').removeClass('selected-page');
    $('.home-page-btn').addClass('selected-page');

    $('title').text('Admin Panel - <?php echo $websiteName ?>')
</script>


<?php
$day = date("Y-m-d");
$aMonthAgo = date("Y-m-d", strtotime('-1 month', strtotime($day)));
$aDayAgo = date("Y-m-d", strtotime('-1 day', strtotime($day)));

$dailyAnalysis = $db->prepare('SELECT * FROM daily_analytics WHERE interaction_day BETWEEN "' . $aMonthAgo  . '" AND "' . $day . '" ORDER BY interaction_day DESC');
$dailyAnalysis->execute();
$dailyGet = $dailyAnalysis->fetchAll(PDO::FETCH_ASSOC);

$monthlyAnalysis = $db->prepare('SELECT YEAR(interaction_day), MONTH(interaction_day), 
SUM(read_count) AS read_count, SUM(visitor_count) AS visitor_count,
SUM(comment_count) AS comment_count, interaction_day
FROM daily_analytics
GROUP BY YEAR(interaction_day), MONTH(interaction_day)
ORDER BY YEAR(interaction_day) DESC, MONTH(interaction_day) DESC');
$monthlyAnalysis->execute();
$monthlyGet = $monthlyAnalysis->fetchAll(PDO::FETCH_ASSOC);

?>

<!-- Daily Chart -->
<script>
    var options = {
        colors: ['#00c964', '#536de6'],
        series: [{
            name: 'Visitor',
            data: [
                <?php
                foreach (array_reverse($dailyGet) as $row) {
                    echo $row['visitor_count'] . ', ';
                }
                ?>
            ]
        }, {
            name: 'Read',
            data: [
                <?php
                foreach (array_reverse($dailyGet) as $row) {
                    echo $row['read_count'] . ', ';
                }
                ?>
            ]
        }],
        chart: {
            height: '100%',
            type: 'area',
            toolbar: {
                show: false,
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth'
        },
        yaxis: [{
            labels: {
                formatter: function(val) {
                    return val.toFixed(0);
                }
            }
        }],
        xaxis: {
            type: 'days',
            categories: [

                <?php
                foreach (array_reverse($dailyGet) as $row) {
                    $string = $row['interaction_day'];
                    $date = DateTime::createFromFormat("Y-m-d", $string);
                    echo $date->format("d") . ', ';
                }
                ?>

            ]
        },
    };
    var chart = new ApexCharts(document.querySelector("#chart1"), options);
    chart.render();
</script>

<!-- Visitor Chart -->
<script>
    var options = {
        colors: ['#00c964'],
        chart: {
            height: 40,
            type: "area",
            sparkline: {
                enabled: true
            },
            dropShadow: {
                enabled: true,
                top: 9,
                left: 9,
                blur: 3,
                opacity: 0.1,
                color: '#00c964'
            }
        },
        dataLabels: {
            enabled: false
        },

        series: [{
            name: ['Total'],
            data: [
                <?php
                $i = 0;
                foreach (array_reverse($monthlyGet) as $row) {
                    $string = $row['interaction_day'];
                    $date = DateTime::createFromFormat("Y-m-d", $string);

                    echo '{
                        x: "' . $date->format("Y M") . '",
                        y: "' . $row['visitor_count'] . '"
                    },';

                    if (++$i == 12) break;
                }
                ?>
            ]
        }],

        stroke: {
            show: true,
            curve: 'smooth',
            lineCap: 'butt',
            colors: undefined,
            width: 3,
            dashArray: 0,
        },

        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0,
                opacityTo: 0,
                stops: [0, 90, 100],
            }
        },

        xaxis: {
            show: false,
            labels: {
                show: false
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },

        },

        yaxis: {
            show: false,
            labels: {
                show: false
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }

        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " Visitor"
                }
            }
        },


    };
    var chart = new ApexCharts(document.querySelector("#chart3"), options);
    chart.render();
</script>

<!-- Read Chart -->
<script>
    var options = {
        colors: ['#536de6'],
        chart: {
            height: 40,
            type: "area",
            sparkline: {
                enabled: true
            },
            dropShadow: {
                enabled: true,
                top: 9,
                left: 9,
                blur: 3,
                opacity: 0.1,
                color: '#536de6'
            }
        },
        dataLabels: {
            enabled: false
        },

        series: [{
            name: ['Total'],
            data: [
                <?php
                $i = 0;
                foreach (array_reverse($monthlyGet) as $row) {
                    $string = $row['interaction_day'];
                    $date = DateTime::createFromFormat("Y-m-d", $string);

                    echo '{
                        x: "' . $date->format("Y M") . '",
                        y: "' . $row['read_count'] . '"
                    },';

                    if (++$i == 12) break;
                }
                ?>
            ]
        }],

        stroke: {
            show: true,
            curve: 'smooth',
            lineCap: 'butt',
            colors: undefined,
            width: 3,
            dashArray: 0,
        },

        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0,
                opacityTo: 0,
                stops: [0, 90, 100],
            }
        },

        xaxis: {
            show: false,
            labels: {
                show: false
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            },

        },

        yaxis: {
            show: false,
            labels: {
                show: false
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }

        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " Read"
                }
            }
        },


    };
    var chart = new ApexCharts(document.querySelector("#chart4"), options);
    chart.render();
</script>

<!-- Comment Chart -->
<script>
    var options = {
        colors: ['#ff6600'],
        chart: {
            height: 40,
            type: "area",
            sparkline: {
                enabled: true
            },
            dropShadow: {
                enabled: true,
                top: 6,
                left: 6,
                blur: 3,
                opacity: 0.1,
                color: '#ff6600'
            }
        },
        dataLabels: {
            enabled: false
        },
        fill: {
            colors: '#ff6600',
            opacity: 0.9,
            type: 'gradient',
            fillTo: 20,
        },
        series: [{
            name: ['Total'],
            data: [
                <?php
                $i = 0;
                foreach (array_reverse($monthlyGet) as $row) {
                    $string = $row['interaction_day'];
                    $date = DateTime::createFromFormat("Y-m-d", $string);

                    echo '{
                        x: "' . $date->format("Y M") . '",
                        y: "' . $row['comment_count'] . '"
                    },';

                    if (++$i == 12) break;
                }
                ?>
            ]
        }],
        stroke: {
            show: true,
            curve: 'smooth',
            lineCap: 'butt',
            colors: undefined,
            width: 2,
            dashArray: 0,
        },

        xaxis: {
            show: false,
            labels: {
                show: false
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }
        },

        yaxis: {
            show: false,
            labels: {
                show: false
            },
            axisBorder: {
                show: false
            },
            axisTicks: {
                show: false
            }

        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val + " Comment"
                }
            }
        }
    };
    var chart = new ApexCharts(document.querySelector("#chart5"), options);
    chart.render();
</script>