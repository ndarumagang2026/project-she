import { mountChart, readConfig } from '../helpers';

const formatKg = (value) => `${new Intl.NumberFormat('id-ID', { maximumFractionDigits: 1 }).format(Number(value) || 0)} kg`;

export default (el) => {
    const { categories = [], dates = [], data = [], seriesName = 'Limbah Masuk' } = readConfig(el);
    const maxVal = Math.max(...data.map((v) => Number(v) || 0), 0);

    mountChart(el, (dark) => ({
        series: [{ name: seriesName, data }],
        colors: [dark ? '#22c55e' : '#15803d'],
        chart: {
            fontFamily: 'Outfit, sans-serif',
            type: 'bar',
            height: 220,
            toolbar: { show: false },
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '42%',
                borderRadius: 8,
                borderRadiusApplication: 'end',
            },
        },
        dataLabels: {
            enabled: false,
        },
        stroke: {
            show: false,
        },
        xaxis: {
            categories,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: {
                    colors: dark ? '#98A2B3' : '#667085',
                    fontFamily: 'Outfit, sans-serif',
                    fontSize: '12px',
                    fontWeight: 500,
                },
            },
        },
        yaxis: {
            min: 0,
            max: maxVal > 0 ? undefined : 100,
            tickAmount: 4,
            labels: {
                formatter: (val) => `${Math.round(val)}`,
                style: {
                    colors: dark ? '#98A2B3' : '#667085',
                    fontFamily: 'Outfit, sans-serif',
                    fontSize: '12px',
                },
            },
        },
        grid: {
            borderColor: dark ? '#1D2939' : '#F2F4F7',
            strokeDashArray: 4,
            yaxis: { lines: { show: true } },
            xaxis: { lines: { show: false } },
        },
        fill: {
            type: 'solid',
            opacity: 1,
        },
        legend: { show: false },
        tooltip: {
            theme: dark ? 'dark' : 'light',
            x: {
                formatter: (_val, opts) => {
                    const idx = opts?.dataPointIndex ?? 0;
                    const day = categories[idx] ?? '';
                    const dateLabel = dates[idx] ?? '';
                    return dateLabel ? `${day}, ${dateLabel}` : day;
                },
            },
            y: {
                formatter: (val) => formatKg(val),
            },
        },
    }));
};
