package com.dma.app.dto;

public class UserPackageDto {
    private Long id;
    private Long user_id;
    private Long package_id;
    private String package_name;
    private Double daily_income;
    private Integer remaining_days;
    private String status;

    public Long getId() {
        return id;
    }

    public void setId(Long id) {
        this.id = id;
    }

    public Long getUser_id() {
        return user_id;
    }

    public void setUser_id(Long user_id) {
        this.user_id = user_id;
    }

    public Long getPackage_id() {
        return package_id;
    }

    public void setPackage_id(Long package_id) {
        this.package_id = package_id;
    }

    public String getPackage_name() {
        return package_name;
    }

    public void setPackage_name(String package_name) {
        this.package_name = package_name;
    }

    public Double getDaily_income() {
        return daily_income;
    }

    public void setDaily_income(Double daily_income) {
        this.daily_income = daily_income;
    }

    public Integer getRemaining_days() {
        return remaining_days;
    }

    public void setRemaining_days(Integer remaining_days) {
        this.remaining_days = remaining_days;
    }

    public String getStatus() {
        return status;
    }

    public void setStatus(String status) {
        this.status = status;
    }
}




