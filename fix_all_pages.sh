#!/bin/bash

# Script untuk memperbaiki semua halaman dengan solusi yang sama seperti order-manager

echo "Memperbaiki semua halaman..."

# Array of pages to fix
pages=(
    "customer-database"
    "promo"
    "product-settings"
    "referral-info"
    "order-review"
    "order-reconciliation"
    "cms-user-manager"
    "driver-manager"
    "reporting"
)

# Function to fix a page
fix_page() {
    local page=$1
    local file="resources/views/${page}/main.blade.php"
    
    echo "Memperbaiki ${page}..."
    
    if [ ! -f "$file" ]; then
        echo "File $file tidak ditemukan!"
        return
    fi
    
    # Backup original file
    cp "$file" "${file}.backup"
    
    # Fix common issues
    # 1. Remove invisible and data-toggle="appear"
    sed -i '' 's/class="block block-rounded invisible" data-toggle="appear"/class="block block-rounded"/g' "$file"
    
    # 2. Update Bootstrap classes
    sed -i '' 's/form-control col-/form-select col-/g' "$file"
    sed -i '' 's/input-group-prepend col-/col-/g' "$file"
    sed -i '' 's/float-right/w-100/g' "$file"
    sed -i '' 's/fa fa-search/fas fa-search/g' "$file"
    
    # 3. Remove js-dataTable-full-pagination class
    sed -i '' 's/js-dataTable-full-pagination//g' "$file"
    
    # 4. Add mb-3 to headings
    sed -i '' 's/<h6 class="text-left">/<h6 class="text-left mb-3">/g' "$file"
    
    echo "✅ ${page} diperbaiki"
}

# Fix each page
for page in "${pages[@]}"; do
    fix_page "$page"
done

echo "Selesai memperbaiki semua halaman!"
echo "Sekarang perlu manual update script section untuk setiap halaman."
