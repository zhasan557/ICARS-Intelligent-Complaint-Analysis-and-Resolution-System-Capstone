document.addEventListener('DOMContentLoaded', () => {
    const role = document.getElementById('f-role');
    const department = document.getElementById('department-group');
    if (!role || !department) return;

    const updateDepartmentVisibility = () => {
        department.hidden = role.value !== 'staff';
    };
    role.addEventListener('change', updateDepartmentVisibility);
    updateDepartmentVisibility();
});
