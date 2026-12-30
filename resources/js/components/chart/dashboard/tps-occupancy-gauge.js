import { mountChart, readConfig } from '../helpers';

export default (el) => {
    const { series = [0], percentage = 0, usedLabel = '', status = 'aman' } = readConfig(el);

    const resolveAccent = (dark) => {
        if (status === 'penuh') {
            return dark ? '#f97066' : '#d92d20';
        }
        if (status === 'waspada') {
            return dark ? '#fdb022' : '#dc6803';
        }
        return dark ? '#22c55e' : '#15803d';
    };

    mountChart(el, (dark) => ({
        series,
        colors: [resolveAccent(dark)],
        chart: {
            fontFamily: 'Outfit, sans-serif',
            type: 'radialBar',
            height: 250,
            sparkline: { enabled: true },
        },
        plotOptions: {
            radialBar: {
                startAngle: -90,
                endAngle: 90,
                hollow: {
                    size: '74%',
                },
                track: {
                    background: dark ? '#1D2939' : '#E4E7EC',
                    strokeWidth: '100%',
                    margin: 6,
                },
                dataLabels: {
                    name: {
                        show: true,
                        offsetY: 16,
                        fontSize: '12px',
                        fontWeight: 500,
                        color: dark ? '#98A2B3' : '#667085',
                    },
                    value: {
                        fontSize: '30px',
                        fontWeight: 700,
                        offsetY: -22,
                        color: dark ? '#FFFFFF' : '#101828',
                        formatter: () => `${Number(percentage).toFixed(1)}%`,
                    },
                },
            },
        },
        fill: {
            type: 'solid',
            opacity: 1,
        },
        stroke: {
            lineCap: 'round',
        },
        labels: [usedLabel],
    }));
};
