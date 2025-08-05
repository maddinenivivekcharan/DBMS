import pandas as pd
import mysql.connector
from sklearn.ensemble import RandomForestClassifier
from sklearn.preprocessing import LabelEncoder
import joblib
import sys

def fetch_data_from_db():
    connection = mysql.connector.connect(
        host="localhost",
        user="root",
        password="vsl123",  # XAMPP default password
        database="pharmogene"  # Replace with your database name
    )
    queries = {
        "snp": "SELECT * FROM snp",
        "patient_snp": "SELECT * FROM patient_snp",
        "patient_disease": "SELECT * FROM patient_disease",
        "drug": "SELECT * FROM drug",
        "disease": "SELECT * FROM disease",
        "disease_drug": "SELECT * FROM disease_drug"
    }
    data = {key: pd.read_sql(query, connection) for key, query in queries.items()}
    connection.close()
    return data

def preprocess_data(data):
    disease_drug_merged = pd.merge(data['disease_drug'], data['disease'], on='disease_id')
    patient_disease_drug = pd.merge(data['patient_disease'], disease_drug_merged, on='disease_id')
    patient_drug_snp = pd.merge(patient_disease_drug, data['patient_snp'], on='Patient_ID')
    patient_snp_full = pd.merge(patient_drug_snp, data['snp'], on='SNP_ID')
    patient_snp_full = pd.merge(patient_snp_full, data['drug'], left_on='drug_id', right_on='Drug_ID')

    processed_data = patient_snp_full[["Patient_ID", "disease_id", "drug_id", "Allele", "Effect"]]
    label_encoders = {}
    for col in ["Allele", "Effect"]:
        le = LabelEncoder()
        processed_data[col] = le.fit_transform(processed_data[col])
        label_encoders[col] = le
    return processed_data, label_encoders

def recommend_drug(disease_id, allele, effect, model, label_encoders, drug_table):
    le_allele = label_encoders["Allele"]
    le_effect = label_encoders["Effect"]

    allele_encoded = le_allele.transform([allele])[0]
    effect_encoded = le_effect.transform([effect])[0]

    input_data = pd.DataFrame([[disease_id, allele_encoded, effect_encoded]], columns=["disease_id", "Allele", "Effect"])
    predicted_drug_id = model.predict(input_data)[0]

    drug_name = drug_table.loc[drug_table['Drug_ID'] == predicted_drug_id, 'Name'].values[0]
    return drug_name

if __name__ == "__main__":
    # Get inputs from command-line arguments
    disease_id = int(sys.argv[1])
    allele = sys.argv[2]
    effect = sys.argv[3]

    # Fetch data and load model
    data = fetch_data_from_db()
    processed_data, label_encoders = preprocess_data(data)
    model = joblib.load("drug_response_model.pkl")

    # Predict drug
    predicted_drug = recommend_drug(disease_id, allele, effect, model, label_encoders, data['drug'])
    print(f"Recommended Drug: {predicted_drug}")
