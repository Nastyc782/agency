package com.dma.app.dto;

import java.util.List;

public class DashboardDto {
    private UserDto user;
    private List<UserPackageDto> packages;
    private List<ActivityDto> activities;

    public UserDto getUser() {
        return user;
    }

    public void setUser(UserDto user) {
        this.user = user;
    }

    public List<UserPackageDto> getPackages() {
        return packages;
    }

    public void setPackages(List<UserPackageDto> packages) {
        this.packages = packages;
    }

    public List<ActivityDto> getActivities() {
        return activities;
    }

    public void setActivities(List<ActivityDto> activities) {
        this.activities = activities;
    }
}




