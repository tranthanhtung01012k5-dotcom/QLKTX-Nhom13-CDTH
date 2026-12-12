<script>
document.addEventListener('DOMContentLoaded', () => {
    const connectFloors = (buildingId, floorId) => {
        const building = document.getElementById(buildingId);
        const floor = document.getElementById(floorId);
        if (!building || !floor) return;

        const sync = (clear = false) => {
            let selectedHidden = false;
            Array.from(floor.options).forEach((option) => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const matches = !building.value || option.dataset.buildingId === building.value;
                option.hidden = !matches;
                selectedHidden ||= option.selected && !matches;
            });

            if (clear || selectedHidden) floor.value = '';
        };

        building.addEventListener('change', () => sync(true));
        sync();
    };

    connectFloors('room-filter-building', 'room-filter-floor');
    connectFloors('room-form-building', 'room-form-floor');
});
</script>