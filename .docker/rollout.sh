#!/bin/bash

echo "Copying newly created files or directories to shared"
mkdir -p shared/uploads/;
cp -dR deploy-cache/public/uploads/. shared/uploads/;
mkdir -p shared/attachments/;
cp -dR deploy-cache/storage/uploads/attachments/. shared/attachments/;
mkdir -p shared/runtime/;
cp -dR deploy-cache/storage/runtime/. shared/runtime/;

# Creating release folder by copying current deploy-cache
if [ ! -d "releases/$REVISION" ];
then
     echo "Creating: releases/$REVISION/"
     mkdir -p releases/$REVISION/;
     cp -dR deploy-cache/. releases/$REVISION/;
fi

# Execute deployment script
cd releases/$REVISION/;
bash .docker/deploy.sh;
cd -;

# Switch for atomic release
echo "Linking current to revision: $REVISION"
rm -f current
ln -s releases/$REVISION current

echo "Removing old releases"
cd releases && ls -t | tail -n +4 | xargs rm -rf
